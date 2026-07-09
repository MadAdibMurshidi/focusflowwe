@extends('layouts.focus')

@section('content')
<style>
    /* Large Circular Timer ring wrapper */
    .ff-timer-circle {
        width: 320px;
        height: 320px;
        border: 8px solid rgba(30, 39, 65, 0.8);
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 40px auto;
        position: relative;
    }
    .ff-timer-digits {
        font-size: 4.5rem;
        font-weight: 800;
        letter-spacing: -2px;
        color: #ffffff;
        line-height: 1;
    }
    .ff-timer-label {
        color: #64748b;
        font-weight: 600;
        font-size: 0.9rem;
        margin-top: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    /* Control Action Circle Buttons */
    .ff-action-btn {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        transition: all 0.2s ease;
    }
    .ff-btn-play {
        background: linear-gradient(135deg, #ff8c6b, #ff6b6b);
        color: white;
        transform: scale(1.1);
    }
    .ff-btn-secondary {
        background-color: rgba(30, 39, 65, 0.8);
        color: #a0aec0;
        border: 1px solid rgba(255,255,255,0.02);
    }
    /* Time segment switcher capsules */
    .ff-pill-btn {
        background-color: rgba(30, 39, 65, 0.6);
        color: #a0aec0;
        border: 1px solid rgba(255,255,255,0.03);
        padding: 8px 18px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s;
    }
    .ff-pill-btn.active {
        background-color: rgba(45, 55, 85, 0.9);
        color: #ffffff;
        border-color: rgba(255,255,255,0.1);
    }
    /* Distraction box element wrapper */
    .ff-alert-box {
        background-color: rgba(28, 37, 61, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.03);
        border-radius: 12px;
        padding: 12px 24px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #a0aec0;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .ff-alert-count { color: #ff8c6b; font-weight: 700; }
    .ff-footer-panel {
        background-color: rgba(28, 37, 61, 0.4);
        border-radius: 14px;
        padding: 14px;
        margin-top: 30px;
        color: #a0aec0;
        font-size: 0.9rem;
        font-weight: 600;
    }
</style>

<div class="row justify-content-center text-center">
    <div class="col-md-6">
        
        <!-- Timer Display Card -->
        <div class="ff-timer-circle">
            <div class="ff-timer-digits" id="timer-display">25:00</div>
            <div class="ff-timer-label" id="timer-label">Focus Time</div>
        </div>

        <!-- Action Control Triggers -->
        <div class="d-flex justify-content-center align-items-center gap-4 mb-3">
            <button class="ff-action-btn ff-btn-secondary" id="reset-btn">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>
            
            <button class="ff-action-btn ff-btn-play" id="start-btn">
                <i class="bi bi-play-fill" id="play-icon"></i>
            </button>
            
            <!-- WIRED TO API: Added the click handler to your existing exclamation button -->
            <button class="ff-action-btn ff-btn-secondary" id="action-right-btn" onclick="logDistractionToAPI()">
                <i class="bi bi-exclamation-circle" id="action-right-icon"></i>
            </button>
        </div>

        <!-- NEW: Dynamic Live API Counter displayed beneath controls -->
        <div class="mb-4">
            <span class="badge bg-secondary px-3 py-2 text-wrap" style="border-radius: 50px; font-size: 0.85rem; background-color: rgba(255,255,255,0.1) !important;">
                ⚠️ Distractions: <strong id="DailyDistractionsCounter">{{ Auth::user()->distractions_count ?? 0 }}</strong>
            </span>
        </div>

        <!-- Interval Selector Pill Toggles -->
        <div class="d-flex justify-content-center gap-2 mb-4" id="timer-pill-group">
            <button class="ff-pill-btn active">25 min</button>
            <button class="ff-pill-btn">15 min</button>
            <button class="ff-pill-btn">5 min break</button>
        </div>

    </div>
</div>

<script>
    let timer;
    let isRunning = false;
    
    // Completely independent tracking states for every single option
    let timeLeft25 = 25 * 60; 
    let timeLeft15 = 15 * 60; 
    let breakTimeLeft = 5 * 60;       
    
    // Tracks exactly which track option is currently active on screen
    // Options: '25', '15', or 'break'
    let currentMode = '25';        

    // DOM Target Identifiers
    const display = document.getElementById('timer-display');
    const startBtn = document.getElementById('start-btn');
    const playIcon = document.getElementById('play-icon');
    const resetBtn = document.getElementById('reset-btn');
    const timerLabel = document.getElementById('timer-label');
    
    // Target only the time setting buttons inside the timer-pill-group container
    const pillButtons = document.querySelectorAll('#timer-pill-group .ff-pill-btn');
    
    // Multi-purpose dynamic button elements
    const actionRightBtn = document.getElementById('action-right-btn');
    const actionRightIcon = document.getElementById('action-right-icon');

    // NEW FUNCTION: Sends the completed session data back to your Laravel database
    function logCompletedSession(minutesSpent) {
        fetch('/timer/log', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                duration: minutesSpent 
            })
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(data => console.log('Session saved to database successfully!', data))
        .catch(error => console.error('API Error logging session:', error));
    }

    // Numerical renderer dynamically reading from the active target state variable
    function updateDisplay() {
        let activeSeconds;
        if (currentMode === '25') activeSeconds = timeLeft25;
        else if (currentMode === '15') activeSeconds = timeLeft15;
        else if (currentMode === 'break') activeSeconds = breakTimeLeft;

        let minutes = Math.floor(activeSeconds / 60);
        let seconds = activeSeconds % 60;
        display.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // Dynamic UI Toggling: Adjust the right action button based on mode state
        if (currentMode === 'break') {
            actionRightIcon.className = "bi bi-skip-forward-fill"; 
            actionRightBtn.style.borderColor = "#38bdf8";          
        } else {
            actionRightIcon.className = "bi bi-exclamation-circle"; 
            actionRightBtn.style.borderColor = "";                 
        }
    }

    // Helper function to gracefully return to the primary 25 min focus timeline
    function returnToDefaultFocus() {
        clearInterval(timer);
        isRunning = false;
        playIcon.className = 'bi bi-play-fill';
        currentMode = '25';
        breakTimeLeft = 5 * 60; // Reset break duration for future sessions
        
        pillButtons.forEach(btn => {
            if (btn.textContent.includes('25')) btn.classList.add('active');
            else btn.classList.remove('active');
        });
        
        if(timerLabel) timerLabel.textContent = "Focus Time";
        updateDisplay();
    }

    // Play / Pause toggle listener
    startBtn.addEventListener('click', () => {
        if (isRunning) {
            clearInterval(timer);
            playIcon.className = 'bi bi-play-fill';
        } else {
            playIcon.className = 'bi bi-pause-fill';
            timer = setInterval(() => {
                // Subtract strictly from the isolated active time variable
                if (currentMode === '25') {
                    if (timeLeft25 > 0) { 
                        timeLeft25--; 
                        updateDisplay(); 
                    } else { 
                        clearInterval(timer); 
                        isRunning = false; 
                        playIcon.className = 'bi bi-play-fill'; 
                        
                        logCompletedSession(25); // 🚀 TRIGGER LOG FOR 25 MINS
                        
                        alert("25 Min Focus sprint complete!"); 
                    }
                } 
                else if (currentMode === '15') {
                    if (timeLeft15 > 0) { 
                        timeLeft15--; 
                        updateDisplay(); 
                    } else { 
                        clearInterval(timer); 
                        isRunning = false; 
                        playIcon.className = 'bi bi-play-fill'; 
                        
                        logCompletedSession(15); // 🚀 TRIGGER LOG FOR 15 MINS
                        
                        alert("15 Min Focus sprint complete!"); 
                    }
                } 
                else if (currentMode === 'break') {
                    if (breakTimeLeft > 0) { 
                        breakTimeLeft--; 
                        updateDisplay(); 
                    } else { 
                        logCompletedSession(5); // 🚀 TRIGGER LOG FOR 5 MIN BREAK
                        
                        returnToDefaultFocus(); 
                        alert("Break over! Ready to focus?"); 
                    }
                }
            }, 1000);
        }
        isRunning = !isRunning;
    });

    // Reset listener: ONLY wipes the currently selected mode back to its original baseline!
    resetBtn.addEventListener('click', () => {
        clearInterval(timer);
        isRunning = false;
        playIcon.className = 'bi bi-play-fill';

        if (currentMode === '25') timeLeft25 = 25 * 60;
        else if (currentMode === '15') timeLeft15 = 15 * 60;
        else if (currentMode === 'break') breakTimeLeft = 5 * 60;

        updateDisplay();
    });

    // CONNECTING PILL SWITCHES
    pillButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Stop the running clock loop temporarily while swapping channels
            clearInterval(timer);
            isRunning = false;
            playIcon.className = 'bi bi-play-fill';

            pillButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            if (this.textContent.includes('break')) {
                currentMode = 'break';
                if(timerLabel) timerLabel.textContent = "Break Time";
            } else if (this.textContent.includes('15')) {
                currentMode = '15';
                if(timerLabel) timerLabel.textContent = "Short Focus";
            } else if (this.textContent.includes('25')) {
                currentMode = '25';
                if(timerLabel) timerLabel.textContent = "Focus Time";
            }

            // Update display to render whatever saved time is left on this specific channel
            updateDisplay();
        });
    });
</script>

<script>
function logDistractionToAPI() {
    const url = '/log-distraction';
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Network error');
        return response.json();
    })
    .then(data => {
        if(data.success) {
            console.log('Distraction tracked! New total: ' + data.new_count);
            
            // Find our counter badge and change the number smoothly
            const counterElement = document.getElementById('DailyDistractionsCounter');
            if (counterElement) {
                counterElement.innerText = data.new_count;
            }
        }
    })
    .catch(error => console.error('API Error:', error));
}
</script>
@endsection