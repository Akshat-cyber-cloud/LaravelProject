<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestMongoConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:test-mongo';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test MongoDB Connection';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Attempting to connect to MongoDB...");

        try {
            // Get the mongodb database connection
            $connection = DB::connection('mongodb');
            
            // Check if we can write a test document to a temporary collection
            $this->info("Writing a test document to 'test_connection' collection...");
            
            $collection = $connection->getCollection('test_connection');
            
            $result = $collection->insertOne([
                'title' => 'LearnBridge Mongo Test',
                'created_at' => now()->toIso8601String(),
                'status' => 'Active',
            ]);

            $this->info("Document written successfully! ID: " . $result->getInsertedId());

            // Fetch the document back
            $this->info("Retrieving the test document...");
            $document = $collection->findOne(['_id' => $result->getInsertedId()]);

            if ($document) {
                $this->info("--------------------------------------------------");
                $this->info("🎉 SUCCESS: MongoDB Connection is 100% HEALTHY and WORKING!");
                $this->info("--------------------------------------------------");
                $this->line(json_encode($document, JSON_PRETTY_PRINT));
            } else {
                $this->error("Failed to retrieve the inserted test document.");
            }

            // Cleanup
            $collection->deleteOne(['_id' => $result->getInsertedId()]);
            $this->info("Cleaned up the test document.");

        } catch (\Exception $e) {
            $this->error("MongoDB Connection Failed!");
            $this->error($e->getMessage());
        }
    }
}
