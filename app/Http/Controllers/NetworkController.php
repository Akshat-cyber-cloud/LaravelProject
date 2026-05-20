<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FriendRequest;
use App\Models\ChatMessage;
use App\Models\StudentActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NetworkController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // 1. Get all other users (excluding current user)
        $allUsers = User::where('_id', '!=', $user->id)->latest()->get();

        // 2. Incoming pending requests
        $incomingRequests = FriendRequest::where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->with('sender')
            ->get();

        // 3. Outgoing pending requests (IDs only to easily check states in frontend)
        $outgoingPendingIds = FriendRequest::where('sender_id', $user->id)
            ->where('status', 'pending')
            ->pluck('receiver_id')
            ->toArray();

        // 4. Accepted connections (friends)
        $connections = FriendRequest::where(function($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->where('status', 'accepted')
            ->get();

        $friendIds = [];
        foreach ($connections as $conn) {
            if ($conn->sender_id === $user->id) {
                $friendIds[] = $conn->receiver_id;
            } else {
                $friendIds[] = $conn->sender_id;
            }
        }

        $friends = User::whereIn('_id', $friendIds)->get();

        // 5. Active chat conversation
        $activeFriendId = $request->query('chat_with');
        $activeFriend = null;
        $chatMessages = collect();

        if ($activeFriendId) {
            $activeFriend = User::find($activeFriendId);
        } elseif ($friends->count() > 0) {
            $activeFriend = $friends->first();
            $activeFriendId = $activeFriend->id;
        }

        if ($activeFriendId) {
            $chatMessages = ChatMessage::where(function($q) use ($user, $activeFriendId) {
                    $q->where('sender_id', $user->id)
                      ->where('receiver_id', $activeFriendId);
                })
                ->orWhere(function($q) use ($user, $activeFriendId) {
                    $q->where('sender_id', $activeFriendId)
                      ->where('receiver_id', $user->id);
                })
                ->orderBy('created_at', 'asc')
                ->get();
        }

        return view('network.index', [
            'users' => $allUsers,
            'incomingRequests' => $incomingRequests,
            'outgoingPendingIds' => $outgoingPendingIds,
            'friends' => $friends,
            'friendIds' => $friendIds,
            'activeFriend' => $activeFriend,
            'chatMessages' => $chatMessages,
        ]);
    }

    public function sendInvite($receiverId)
    {
        $sender = Auth::user();

        // Check if connection already exists
        $exists = FriendRequest::where(function($q) use ($sender, $receiverId) {
                $q->where('sender_id', $sender->id)->where('receiver_id', $receiverId);
            })
            ->orWhere(function($q) use ($sender, $receiverId) {
                $q->where('sender_id', $receiverId)->where('receiver_id', $sender->id);
            })
            ->first();

        if (!$exists) {
            FriendRequest::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiverId,
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Invitation sent successfully!');
    }

    public function acceptInvite($requestId)
    {
        $req = FriendRequest::find($requestId);
        if ($req && $req->receiver_id === Auth::id()) {
            $req->status = 'accepted';
            $req->save();

            // Track Activity
            StudentActivity::create([
                'user_id' => Auth::id(),
                'activity_type' => 'network_connect',
                'description' => 'Connected with ' . ($req->sender->name ?? 'a peer'),
                'points' => 15,
            ]);

            StudentActivity::create([
                'user_id' => $req->sender_id,
                'activity_type' => 'network_connect',
                'description' => 'Connected with ' . (Auth::user()->name ?? 'a peer'),
                'points' => 15,
            ]);
            
            // Boost XP
            $currentUser = Auth::user();
            $currentUser->xp += 15;
            $currentUser->save();

            $senderUser = User::find($req->sender_id);
            if ($senderUser) {
                $senderUser->xp += 15;
                $senderUser->save();
            }

            return back()->with('success', 'Invitation accepted!');
        }

        return back()->with('error', 'Unable to accept invitation.');
    }

    public function rejectInvite($requestId)
    {
        $req = FriendRequest::find($requestId);
        if ($req && ($req->receiver_id === Auth::id() || $req->sender_id === Auth::id())) {
            $req->delete();
            return back()->with('success', 'Invitation declined.');
        }

        return back()->with('error', 'Unable to reject invitation.');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required',
            'message' => 'required|string',
        ]);

        $msg = ChatMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        // Broadcast event for real-time web sockets
        broadcast(new \App\Events\MessageSent($msg))->toOthers();

        // Track active chat message as activity if they haven't talked in last 1 hour
        StudentActivity::create([
            'user_id' => Auth::id(),
            'activity_type' => 'chat_message',
            'description' => 'Sent a message in Study Group',
            'points' => 2,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'sender_name' => Auth::user()->name,
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=000&color=fff&size=36'
            ]);
        }

        return back();
    }
}
