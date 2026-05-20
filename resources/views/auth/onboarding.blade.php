<x-layouts.auth
    mode="onboarding"
    title="Diagnostic Onboarding — LearnBridge"
    headline="Tailor Your Cognitive Path"
    subline="We use real-time pace, precision rates, and learning sensory models to craft a fully customized, adaptive curriculum built uniquely around your pace."
>
    <div class="wizard-container">
        <!-- Progress Tracker -->
        <div class="wizard-header">
            <div class="wizard-progress-bar">
                <div class="wizard-progress-fill" id="wizard-progress" style="width: 25%"></div>
            </div>
            <div class="wizard-steps-indicators">
                <span class="wizard-step-indicator active" id="ind-1">1. Persona & Domain</span>
                <span class="wizard-step-indicator" id="ind-2">2. Learning Sensory</span>
                <span class="wizard-step-indicator" id="ind-3">3. Diagnostic Quiz</span>
                <span class="wizard-step-indicator" id="ind-4">4. Formulation</span>
            </div>
        </div>

        <!-- ═══════════════════════════════════════
             STAGE 1: PERSONA, DOMAIN & SUBJECTS
        ════════════════════════════════════════ -->
        <div class="wizard-stage active" id="stage-1">
            <h2 class="wizard-title">Who are you?</h2>
            <p class="wizard-subtitle">Select the persona that best describes your current learning phase.</p>

            <!-- Who Are You Grid -->
            <div class="wizard-form-group">
                <div class="card-option-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                    <div class="card-option" onclick="selectPersona('school_student', this)">
                        <div class="card-option-icon" style="color: #10b981; display: flex; justify-content: center; align-items: center; height: 32px; margin-bottom: 8px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z"/>
                                <path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/>
                                <path d="M8 21v-5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v5"/>
                                <path d="M8 10h8"/>
                            </svg>
                        </div>
                        <div style="font-weight: 600; margin-bottom: 2px;">School Student</div>
                        <div style="font-size: 11px; opacity: 0.7;">Class 9 to 12 assessments</div>
                    </div>
                    <div class="card-option" onclick="selectPersona('college_student', this)">
                        <div class="card-option-icon" style="color: #6366f1; display: flex; justify-content: center; align-items: center; height: 32px; margin-bottom: 8px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                        <div style="font-weight: 600; margin-bottom: 2px;">College Student</div>
                        <div style="font-size: 11px; opacity: 0.7;">Undergrad & stream specialization</div>
                    </div>
                    <div class="card-option" onclick="selectPersona('professional', this)">
                        <div class="card-option-icon" style="color: #0ea5e9; display: flex; justify-content: center; align-items: center; height: 32px; margin-bottom: 8px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                            </svg>
                        </div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Professional</div>
                        <div style="font-size: 11px; opacity: 0.7;">Skill upskilling & career transition</div>
                    </div>
                    <div class="card-option" onclick="selectPersona('exam_aspirant', this)">
                        <div class="card-option-icon" style="color: #eab308; display: flex; justify-content: center; align-items: center; height: 32px; margin-bottom: 8px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                                <path d="M4 22h16"/>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                                <path d="M18 2H6v7c0 6 6 7.6 6 7.6s6-1.6 6-7.6Z"/>
                            </svg>
                        </div>
                        <div style="font-weight: 600; margin-bottom: 2px;">Exam Aspirant</div>
                        <div style="font-size: 11px; opacity: 0.7;">Competitive examination prep</div>
                    </div>
                </div>
            </div>

            <!-- Dynamic Domain/Stream Selection -->
            <div class="wizard-form-group" id="domain-section" style="margin-top: 28px; display: none;">
                <label class="wizard-label">What is your domain / stream of study?</label>
                <div class="pill-option-wrap" id="domain-pill-wrap">
                    <!-- Loaded dynamically via JS -->
                </div>
            </div>

            <!-- Dynamic Subjects Multiselect -->
            <div class="wizard-form-group" id="subjects-section" style="margin-top: 28px; display: none;">
                <label class="wizard-label">Select your active subjects (Select all that apply)</label>
                <div class="pill-option-wrap" id="subjects-pill-wrap">
                    <!-- Loaded dynamically via JS -->
                </div>
            </div>

            <!-- Additional settings -->
            <div class="wizard-form-group" style="margin-top: 28px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label class="wizard-label">Preferred Study Medium</label>
                        <select class="wizard-select" id="profile-lang">
                            <option value="English">English</option>
                            <option value="Hindi">Hindi (हिंदी)</option>
                            <option value="Spanish">Spanish (Español)</option>
                            <option value="German">German (Deutsch)</option>
                        </select>
                    </div>
                    <div>
                        <label class="wizard-label">Educational Level / Grade</label>
                        <select class="wizard-select" id="profile-grade">
                            <option value="Beginner/Foundation">Beginner / Foundation</option>
                            <option value="Intermediate/Applied">Intermediate / Applied</option>
                            <option value="Advanced/Specialist">Advanced / Specialist</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="wizard-form-group" style="margin-top: 24px;">
                <label class="wizard-label">Previously Diagnosed Learning Difficulties or Accommodations (Optional)</label>
                <textarea class="wizard-textarea" id="profile-difficulties" placeholder="e.g., Processing pace challenges, mild ADHD, reading assistance requirements, or leave blank..."></textarea>
            </div>

            <div class="wizard-footer-nav" style="margin-top: 32px;">
                <div></div>
                <button type="button" class="wizard-btn-primary" onclick="goToStage(2)">
                    Next Stage
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </div>
        </div>

        <!-- ═══════════════════════════════════════
             STAGE 2: SENSORY COGNITIVE QUESTIONNAIRE
        ════════════════════════════════════════ -->
        <div class="wizard-stage" id="stage-2">
            <h2 class="wizard-title">Sensory Learning Preferences</h2>
            <p class="wizard-subtitle">We personalize content medium based on how your brain naturally retains information.</p>

            <div class="wizard-form-group">
                <label class="wizard-label">1. When encountering a challenging new topic, how do you prefer to start?</label>
                <div class="vark-choice" onclick="selectVark('Visual', this)">
                    <span class="vark-bullet">A</span>
                    <span>Interactive visual animations, flow diagrams, and video lessons.</span>
                </div>
                <div class="vark-choice" onclick="selectVark('Auditory', this)">
                    <span class="vark-bullet">B</span>
                    <span>Spoken explanations, dynamic audio lectures, or podcast dialogues.</span>
                </div>
                <div class="vark-choice" onclick="selectVark('Reading', this)">
                    <span class="vark-bullet">C</span>
                    <span>In-depth descriptive documentation, step-by-step notes, and textbooks.</span>
                </div>
                <div class="vark-choice" onclick="selectVark('Kinesthetic', this)">
                    <span class="vark-bullet">D</span>
                    <span>Interactive code sandboxes, diagnostic worksheets, and practical lab tests.</span>
                </div>
            </div>

            <div class="wizard-form-group" style="margin-top: 28px;">
                <label class="wizard-label">2. What is your comfortable video learning duration preference?</label>
                <div class="card-option-grid">
                    <div class="card-option" onclick="selectAttention('Short Videos (3-5 mins)', this)">
                        <div class="card-option-icon" style="color: #f59e0b; display: flex; justify-content: center; align-items: center; height: 32px; margin-bottom: 8px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                            </svg>
                        </div>
                        <div style="font-weight:600;">Short & Snappy</div>
                        <span style="font-size:11px; opacity:0.7;">Micro-learning bites</span>
                    </div>
                    <div class="card-option" onclick="selectAttention('Detailed Lectures (20-30 mins)', this)">
                        <div class="card-option-icon" style="color: #3b82f6; display: flex; justify-content: center; align-items: center; height: 32px; margin-bottom: 8px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="15" rx="2" ry="2"></rect>
                                <polyline points="17 2 12 7 7 2"></polyline>
                            </svg>
                        </div>
                        <div style="font-weight:600;">Detailed & Deep</div>
                        <span style="font-size:11px; opacity:0.7;">Deep analytical dives</span>
                    </div>
                </div>
            </div>

            <div class="wizard-form-group" style="margin-top: 28px;">
                <label class="wizard-label">3. Select your current digital learning software familiarity:</label>
                <div class="pill-option-wrap">
                    <div class="pill-option" onclick="selectTech('Beginner', this)">Basic / Digital Beginner</div>
                    <div class="pill-option" onclick="selectTech('Intermediate', this)">Comfortable / Digital Regular</div>
                    <div class="pill-option" onclick="selectTech('Advanced', this)">Expert / Highly Tech-literate</div>
                </div>
            </div>

            <div class="wizard-footer-nav" style="margin-top: 32px;">
                <button type="button" class="wizard-btn-secondary" onclick="goToStage(1)">
                    Back
                </button>
                <button type="button" class="wizard-btn-primary" onclick="goToStage(3)">
                    Next Stage
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </div>
        </div>

        <!-- ═══════════════════════════════════════
             STAGE 3: DYNAMIC DIAGNOSTIC ASSESSMENT
        ════════════════════════════════════════ -->
        <div class="wizard-stage" id="stage-3">
            <!-- Loader while pulling dynamic AI questions -->
            <div id="ai-quiz-generation-loader" style="text-align: center; padding: 48px 0;">
                <div class="cognitive-loader">
                    <div class="pulse-ring"></div>
                    <div class="pulse-icon" style="color: #6366f1;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="14" x="3" y="7" rx="2"></rect>
                            <path d="M12 7V3"></path>
                            <path d="M10 3h4"></path>
                            <path d="M8 13v.01"></path>
                            <path d="M16 13v.01"></path>
                            <path d="M10 17h4"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="wizard-title" style="margin-top: 24px;">AI Drafting Diagnostic Quiz...</h3>
                <p class="wizard-subtitle" id="ai-quiz-loader-text">Compiling custom conceptual questions matching your selected subjects...</p>
            </div>

            <!-- Timed Diagnostic Test Area -->
            <div id="quiz-assessment-area" style="display: none;">
                <div class="assessment-header">
                    <div>
                        <h2 class="wizard-title" style="margin-bottom: 2px;">Diagnostic Evaluation</h2>
                        <p class="wizard-subtitle" style="margin-bottom: 0;">Automated assessment tests understanding & response speed.</p>
                    </div>
                    <div class="assessment-timer">
                        <span>⏳ Time: </span><span id="question-timer" style="font-family: monospace; font-weight: bold; color: #14b8a6;">0.0s</span>
                    </div>
                </div>

                <!-- Dynamic Diagnostic Container -->
                <div id="dynamic-questions-container">
                    <!-- Inject generated question markup here dynamically -->
                </div>

                <div class="wizard-footer-nav" style="margin-top: 32px;">
                    <div></div>
                    <button type="button" class="wizard-btn-primary" id="btn-next-question" disabled>
                        Submit Answer & Next
                    </button>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════
             STAGE 4: Adaptive formulation & submission
        ════════════════════════════════════════ -->
        <div class="wizard-stage" id="stage-4" style="text-align: center; padding: 48px 0;">
            <div class="cognitive-loader">
                <div class="pulse-ring"></div>
                <div class="pulse-icon" style="color: #14b8a6;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 1.98-3A2.5 2.5 0 0 1 9.5 2Z"></path>
                        <path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-1.98-3A2.5 2.5 0 0 0 14.5 2Z"></path>
                    </svg>
                </div>
            </div>
            <h2 class="wizard-title" style="margin-top: 24px;">Formulating Your Cognitive Remedial Plan...</h2>
            <p class="wizard-subtitle">We are evaluating your diagnostic precision rates, subject accuracy patterns, sensory learning preference vectors, and solving pace intervals to compile a tailored study dashboard.</p>
            <div class="loader-progress-bar">
                <div class="loader-progress-fill" id="loader-progress"></div>
            </div>
        </div>
    </div>

<script>
// Wizard State Management variables
let currentStage = 1;
let selectedPersona = '';
let selectedDomain = '';
let selectedInterests = [];
let varkStyle = '';
let attentionPreference = '';
let techComfort = '';

// Timed diagnostic variables
let quizQuestions = [];
let currentQuestionIndex = 0;
let questionStartTime = 0;
let questionInterval = null;
let selectedAnswer = '';

// Map of Personas → Domains → Subjects
const personaDataMap = {
    school_student: {
        domains: {
            'General Science': ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'English'],
            'Commerce': ['Accountancy', 'Economics', 'Business Studies', 'Mathematics'],
            'Arts & Humanities': ['History', 'Geography', 'Political Science', 'English']
        }
    },
    college_student: {
        domains: {
            'Engineering / Tech': ['Calculus', 'Data Structures', 'Physics', 'Coding'],
            'Medical / Life Sciences': ['Anatomy', 'Organic Chemistry', 'Biochemistry', 'Biology'],
            'Business & Finance': ['Accounting', 'Microeconomics', 'Corporate Finance', 'Marketing'],
            'Humanities & Social': ['Philosophy', 'Sociology', 'World History', 'Literature']
        }
    },
    professional: {
        domains: {
            'Software Engineering': ['Coding', 'System Design', 'Database Systems', 'Web Development'],
            'Corporate Management': ['Project Management', 'Leadership', 'Operations', 'Economics'],
            'Finance & Auditing': ['Corporate Finance', 'Accounting', 'Aptitude', 'Financial Analysis']
        }
    },
    exam_aspirant: {
        domains: {
            'Engineering (JEE)': ['Mathematics', 'Physics', 'Chemistry'],
            'Medical (NEET)': ['Biology', 'Physics', 'Chemistry'],
            'Aptitude & Reasoning': ['Aptitude', 'Logic', 'English', 'General Studies']
        }
    }
};

// Selection of Persona
function selectPersona(personaId, element) {
    document.querySelectorAll('#stage-1 .card-option').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    selectedPersona = personaId;
    selectedDomain = '';
    selectedInterests = [];

    // Render domains
    const domainSection = document.getElementById('domain-section');
    const domainWrap = document.getElementById('domain-pill-wrap');
    domainWrap.innerHTML = '';
    
    const domains = personaDataMap[personaId].domains;
    Object.keys(domains).forEach(domainName => {
        const pill = document.createElement('div');
        pill.className = 'pill-option';
        pill.innerText = domainName;
        pill.onclick = () => selectDomain(domainName, pill);
        domainWrap.appendChild(pill);
    });

    domainSection.style.display = 'block';
    document.getElementById('subjects-section').style.display = 'none';
}

// Selection of Domain
function selectDomain(domainName, element) {
    document.querySelectorAll('#domain-pill-wrap .pill-option').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    selectedDomain = domainName;
    selectedInterests = [];

    // Render subjects checklist
    const subjectsSection = document.getElementById('subjects-section');
    const subjectsWrap = document.getElementById('subjects-pill-wrap');
    subjectsWrap.innerHTML = '';

    const subjects = personaDataMap[selectedPersona].domains[domainName];
    subjects.forEach(subjectName => {
        const pill = document.createElement('div');
        pill.className = 'pill-option';
        pill.innerText = subjectName;
        pill.onclick = () => toggleSubject(subjectName, pill);
        subjectsWrap.appendChild(pill);
    });

    subjectsSection.style.display = 'block';
}

// Toggle subject checklist
function toggleSubject(subjectName, element) {
    element.classList.toggle('active');
    if (element.classList.contains('active')) {
        selectedInterests.push(subjectName);
    } else {
        selectedInterests = selectedInterests.filter(s => s !== subjectName);
    }
}

// Stage 2 questionnaire selections
function selectVark(style, element) {
    document.querySelectorAll('#stage-2 .vark-choice').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    varkStyle = style;
}

function selectAttention(pref, element) {
    document.querySelectorAll('#stage-2 .card-option').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    attentionPreference = pref;
}

function selectTech(level, element) {
    document.querySelectorAll('#stage-2 .pill-option').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    techComfort = level;
}

// Dynamic Navigation
function goToStage(stageNum) {
    if (stageNum === 2) {
        if (!selectedPersona) {
            alert("Please select your academic or professional persona.");
            return;
        }
        if (!selectedDomain) {
            alert("Please select your stream/domain of study.");
            return;
        }
        if (selectedInterests.length === 0) {
            alert("Please select at least one core subject.");
            return;
        }
    }

    if (stageNum === 3) {
        if (!varkStyle || !attentionPreference || !techComfort) {
            alert("Please select all learning style preferences to proceed.");
            return;
        }
        fetchDiagnosticQuestions();
    }

    document.querySelectorAll('.wizard-stage').forEach(el => el.classList.remove('active'));
    document.getElementById('stage-' + stageNum).classList.add('active');

    // Update Progress Indicator
    const pct = stageNum === 1 ? 25 : (stageNum === 2 ? 50 : (stageNum === 3 ? 75 : 100));
    document.getElementById('wizard-progress').style.width = pct + '%';
    
    document.querySelectorAll('.wizard-step-indicator').forEach(el => el.classList.remove('active'));
    document.getElementById('ind-' + stageNum)?.classList.add('active');

    currentStage = stageNum;
}

// Fetch Generated Quiz Questions from API
function fetchDiagnosticQuestions() {
    const loader = document.getElementById('ai-quiz-generation-loader');
    const area = document.getElementById('quiz-assessment-area');
    const loaderText = document.getElementById('ai-quiz-loader-text');
    
    loader.style.display = 'block';
    area.style.display = 'none';
    
    if (loaderText) {
        loaderText.innerText = "Formulating diagnostic test targeting: " + selectedInterests.join(', ') + "...";
    }

    fetch('{{ route('onboarding.generate-questions') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            who_are_you: selectedPersona,
            domain: selectedDomain,
            subjects: selectedInterests
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success && data.questions && data.questions.length >= 10) {
            quizQuestions = data.questions;
            // Initialize user scores tracking
            quizQuestions.forEach(q => {
                q.user_correct = false;
                q.user_time = 0;
            });
            renderQuestion(0);
            loader.style.display = 'none';
            area.style.display = 'block';
        } else {
            alert("Failed to draft diagnostic quiz. Retrying with offline question engine...");
            // Local fallback trigger
            quizQuestions = generateOfflineMockQuestions();
            renderQuestion(0);
            loader.style.display = 'none';
            area.style.display = 'block';
        }
    })
    .catch(err => {
        console.error(err);
        alert("Failed to reach question generator. Initializing offline assessment engine...");
        quizQuestions = generateOfflineMockQuestions();
        renderQuestion(0);
        loader.style.display = 'none';
        area.style.display = 'block';
    });
}

// Render dynamic MCQ
function renderQuestion(index) {
    currentQuestionIndex = index;
    const q = quizQuestions[index];
    const container = document.getElementById('dynamic-questions-container');
    container.innerHTML = '';

    const div = document.createElement('div');
    div.className = 'assessment-question active';
    
    // Header label
    const badge = document.createElement('span');
    badge.className = 'q-badge';
    badge.innerText = `Question ${index + 1} of ${quizQuestions.length} · ${q.subject}`;
    div.appendChild(badge);

    // Question body
    const qTitle = document.createElement('h3');
    qTitle.className = 'q-text';
    qTitle.innerText = q.question_text;
    div.appendChild(qTitle);

    // Option cards
    Object.keys(q.options).forEach(optKey => {
        const optText = q.options[optKey];
        const card = document.createElement('div');
        card.className = 'vark-choice';
        card.onclick = () => selectOption(optKey, card);

        const bullet = document.createElement('span');
        bullet.className = 'vark-bullet';
        bullet.innerText = optKey;
        card.appendChild(bullet);

        const textSpan = document.createElement('span');
        textSpan.innerText = optText;
        card.appendChild(textSpan);

        div.appendChild(card);
    });

    container.appendChild(div);
    selectedAnswer = '';
    document.getElementById('btn-next-question').disabled = true;
    
    // Start stopwatch
    startQuestionTimer();
}

function selectOption(optKey, element) {
    document.querySelectorAll('#dynamic-questions-container .vark-choice').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    selectedAnswer = optKey;
    document.getElementById('btn-next-question').disabled = false;
}

function startQuestionTimer() {
    questionStartTime = Date.now();
    const timerDisplay = document.getElementById('question-timer');
    if (questionInterval) clearInterval(questionInterval);
    
    questionInterval = setInterval(() => {
        const elapsed = (Date.now() - questionStartTime) / 1000;
        timerDisplay.innerText = elapsed.toFixed(1) + 's';
    }, 100);
}

// Next button handler
document.getElementById('btn-next-question').addEventListener('click', () => {
    const elapsedSecs = Math.round((Date.now() - questionStartTime) / 1000);
    const q = quizQuestions[currentQuestionIndex];
    
    // Record accuracy & timing
    q.user_correct = (selectedAnswer === q.correct_option);
    q.user_time = elapsedSecs;

    if (currentQuestionIndex < (quizQuestions.length - 1)) {
        renderQuestion(currentQuestionIndex + 1);
    } else {
        // Diagnostic completed! Transition to Stage 4 & submit
        clearInterval(questionInterval);
        goToStage(4);
        submitDiagnosticsPayload();
    }
});

// Compile scores array by subject to match Laravel schema
function compileSubjectScores() {
    const scores = {};
    quizQuestions.forEach(q => {
        const subj = q.subject;
        if (!scores[subj]) {
            scores[subj] = { correct: 0, total: 0, time_taken: 0 };
        }
        scores[subj].total += 1;
        if (q.user_correct) {
            scores[subj].correct += 1;
        }
        scores[subj].time_taken += q.user_time;
    });
    return scores;
}

// Submit final onboarding diagnostics
function submitDiagnosticsPayload() {
    const subjectScores = compileSubjectScores();
    const details = {
        who_are_you: selectedPersona,
        domain: selectedDomain,
        grade: document.getElementById('profile-grade').value,
        preferred_language: document.getElementById('profile-lang').value,
        subject_interests: selectedInterests,
        diagnosed_difficulties: document.getElementById('profile-difficulties').value,
        learning_style: varkStyle,
        attention_span_preference: attentionPreference,
        tech_comfort: techComfort,
        test_results: subjectScores
    };

    // Loader progress bar animation
    let progress = 0;
    const progressFill = document.getElementById('loader-progress');
    const loadInterval = setInterval(() => {
        progress += 5;
        if (progressFill) progressFill.style.width = progress + '%';
        if (progress >= 100) clearInterval(loadInterval);
    }, 150);

    fetch('{{ route('onboarding.submit') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(details)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 3000);
        } else {
            alert("Submission error. Retrying details transmission...");
            goToStage(3);
        }
    })
    .catch(err => {
        console.error(err);
        alert("A connection error occurred. Re-establishing secure handshake...");
        goToStage(3);
    });
}

// High-fidelity offline baseline questions builder matching subject selections
function generateOfflineMockQuestions() {
    const mockPool = {
        'Mathematics': [
            { subject: 'Mathematics', question_text: 'If 3x + 12 = 30, what is the value of x?', options: { A: '4', B: '6', C: '8', D: '10' }, correct_option: 'B' },
            { subject: 'Mathematics', question_text: 'Solve for x: x^2 - 9 = 0', options: { A: '3 only', B: '-3 only', C: '3 and -3', D: '0' }, correct_option: 'C' }
        ],
        'Calculus': [
            { subject: 'Calculus', question_text: 'What is the derivative of f(x) = x^2 - 5x + 6?', options: { A: '2x - 5', B: 'x - 5', C: '2x', D: '5' }, correct_option: 'A' }
        ],
        'Physics': [
            { subject: 'Physics', question_text: 'What force is responsible for holding the planets in orbit around the Sun?', options: { A: 'Electromagnetic Force', B: 'Strong Nuclear Force', C: 'Gravitational Force', D: 'Friction Force' }, correct_option: 'C' }
        ],
        'Chemistry': [
            { subject: 'Chemistry', question_text: 'What is the pH level of pure distilled water?', options: { A: '5', B: '7', C: '9', D: '14' }, correct_option: 'B' }
        ],
        'Biology': [
            { subject: 'Biology', question_text: 'Which organelle is famously known as the powerhouse of the cell?', options: { A: 'Nucleus', B: 'Ribosome', C: 'Mitochondria', D: 'Chloroplast' }, correct_option: 'C' }
        ],
        'Coding': [
            { subject: 'Coding', question_text: 'In Python, which keyword defines a custom function?', options: { A: 'func', B: 'def', C: 'function', D: 'define' }, correct_option: 'B' }
        ],
        'Aptitude': [
            { subject: 'Aptitude', question_text: 'Complete the pattern: 3, 6, 12, 24, ?', options: { A: '30', B: '36', C: '48', D: '60' }, correct_option: 'C' }
        ]
    };

    const finalQuestions = [];
    selectedInterests.forEach((subj, i) => {
        let key = 'Aptitude';
        Object.keys(mockPool).forEach(poolKey => {
            if (subj.toLowerCase().includes(poolKey.toLowerCase())) {
                key = poolKey;
            }
        });
        const poolQuestions = mockPool[key] || mockPool['Aptitude'];
        const q = poolQuestions[Math.floor(Math.random() * poolQuestions.length)];
        finalQuestions.push({
            subject: subj,
            question_text: q.question_text,
            options: q.options,
            correct_option: q.correct_option
        });
    });

    // Pad to 10 questions
    while (finalQuestions.length < 10) {
        const q = mockPool['Aptitude'][Math.floor(Math.random() * mockPool['Aptitude'].length)];
        finalQuestions.push({
            subject: 'Aptitude',
            question_text: q.question_text,
            options: q.options,
            correct_option: q.correct_option
        });
    }

    return finalQuestions;
}
</script>
</x-layouts.auth>
