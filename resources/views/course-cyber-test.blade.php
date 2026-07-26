@extends('layouts.app')

@section('content')
<!-- Canvas Confetti CDN for Celebration Ribbons -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>
    /* Premium Modern UI Styles */
    body {
        background-color: #f0f4f9;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .test-container {
        max-width: 820px;
        margin: 40px auto;
    }
    .test-card {
        border-radius: 24px;
        border: 1px solid rgba(225, 232, 240, 0.8);
        box-shadow: 0 20px 40px rgba(0, 74, 173, 0.06);
        background: #ffffff;
        padding: 45px;
    }
    .test-header {
        position: relative;
    }
    .test-header h3 {
        color: #004aad;
        font-weight: 800;
        letter-spacing: -0.5px;
    }
    .assessment-badge {
        background: #eef5ff;
        color: #004aad;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 6px 16px;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 12px;
    }
    .question-block {
        background: #ffffff;
        padding: 24px;
        border-radius: 16px;
        border: 1px solid #eaedf1;
        margin-bottom: 24px;
        transition: all 0.25s ease-in-out;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .question-block:hover {
        border-color: #b2d0ff;
        box-shadow: 0 8px 20px rgba(0, 74, 173, 0.06);
    }
    .question-title {
        font-size: 1.05rem;
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 18px;
        line-height: 1.5;
    }

    /* Custom Choice Option Style (Card Effect) */
    .option-card {
        position: relative;
        display: flex;
        align-items: center;
        padding: 14px 18px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .option-card:hover {
        background: #ffffff;
        border-color: #004aad;
        transform: translateX(4px);
    }
    .option-card input[type="radio"] {
        margin-right: 12px;
        width: 18px;
        height: 18px;
        accent-color: #004aad;
        cursor: pointer;
    }
    .option-card label {
        margin: 0;
        cursor: pointer;
        font-weight: 500;
        color: #334155;
        width: 100%;
    }
    .option-card:has(input[type="radio"]:checked) {
        background: #f0f7ff;
        border-color: #004aad;
        box-shadow: 0 4px 12px rgba(0, 74, 173, 0.1);
    }

    .btn-submit-test {
        background: linear-gradient(135deg, #004aad 0%, #0066ff 100%);
        border: none;
        padding: 16px;
        font-size: 1.1rem;
        border-radius: 50px;
        box-shadow: 0 10px 25px rgba(0, 74, 173, 0.25);
        transition: all 0.3s ease;
    }
    .btn-submit-test:hover {
        background: linear-gradient(135deg, #003680 0%, #004aad 100%);
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(0, 74, 173, 0.35);
    }

    /* Modal Tweaks */
    .celebration-modal .modal-content, .failure-modal .modal-content {
        border-radius: 28px !important;
        border: none;
        background: #ffffff;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2) !important;
    }
    .celebration-badge, .failure-badge {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        animation: trophyBounce 1.5s infinite cubic-bezier(0.4, 0, 0.6, 1);
    }
    .celebration-badge {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        box-shadow: 0 15px 30px rgba(16, 185, 129, 0.35);
    }
    .failure-badge {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        color: #ffffff;
        box-shadow: 0 15px 30px rgba(239, 68, 68, 0.35);
    }
    @keyframes trophyBounce {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-8px) scale(1.05); }
    }
    .credit-reward-box {
        background: #f0fdf4;
        border: 2px dashed #86efac;
        border-radius: 18px;
        padding: 14px;
        display: inline-block;
        min-width: 220px;
    }
    .btn-claim-rewards, .btn-retry {
        border: none;
        padding: 12px 32px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    .btn-claim-rewards {
        background: linear-gradient(135deg, #004aad 0%, #0066ff 100%);
        color: #ffffff !important;
        box-shadow: 0 10px 20px rgba(0, 74, 173, 0.3);
    }
    .btn-retry {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        color: #ffffff !important;
        box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
    }
</style>

<div class="container test-container">

    <!-- Test Form Card -->
    <div class="card test-card" id="test-card">
        <div class="test-header text-center mb-5">
            <span class="assessment-badge"><i class="fa-solid fa-award me-1"></i> FINAL EVALUATION</span>
            <h3 class="mb-2">Cybersecurity Fundamentals Assessment</h3>
            <p class="text-muted fs-6">Answer at least <strong class="text-primary">10 out of 15</strong> questions correctly to pass and earn <strong class="text-success">+10 Credits</strong></p>
            <hr class="mt-4 opacity-25">
        </div>

        <!-- Direct Laravel Form Action -->
        <form action="{{ route('course.completeTest', $course->id ?? 1) }}" method="POST" id="quizForm">
            @csrf

            <!-- 15 Cybersecurity Questions Start Here -->
            
            <!-- Q1 -->
            <div class="question-block">
                <h5 class="question-title">1. What is the primary goal of cybersecurity?</h5>
                <div class="option-card">
                    <input type="radio" name="q1" value="correct" id="q1a" required>
                    <label for="q1a">To protect systems, networks, and data from digital attacks</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q1" value="wrong" id="q1b">
                    <label for="q1b">To design complex websites for corporate clients</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q1" value="wrong" id="q1c">
                    <label for="q1c">To increase the internet speed of a network</label>
                </div>
            </div>

            <!-- Q2 -->
            <div class="question-block">
                <h5 class="question-title">2. What is Phishing?</h5>
                <div class="option-card">
                    <input type="radio" name="q2" value="wrong" id="q2a" required>
                    <label for="q2a">A method of upgrading computer hardware safely</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q2" value="correct" id="q2b">
                    <label for="q2b">Sending fraudulent communications that appear to come from a reputable source to steal data</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q2" value="wrong" id="q2c">
                    <label for="q2c">A type of antivirus software</label>
                </div>
            </div>

            <!-- Q3 -->
            <div class="question-block">
                <h5 class="question-title">3. What does malware stand for?</h5>
                <div class="option-card">
                    <input type="radio" name="q3" value="wrong" id="q3a" required>
                    <label for="q3a">Multiple Hardware</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q3" value="wrong" id="q3b">
                    <label for="q3b">Malfunctioning Aware</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q3" value="correct" id="q3c">
                    <label for="q3c">Malicious Software</label>
                </div>
            </div>

            <!-- Q4 -->
            <div class="question-block">
                <h5 class="question-title">4. Which of the following is an example of a strong password practice?</h5>
                <div class="option-card">
                    <input type="radio" name="q4" value="correct" id="q4a" required>
                    <label for="q4a">Using a complex combination of upper/lowercase letters, numbers, and symbols</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q4" value="wrong" id="q4b">
                    <label for="q4b">Using your pet's name or birthdate so you don't forget it</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q4" value="wrong" id="q4c">
                    <label for="q4c">Writing it on a sticky note attached to your monitor</label>
                </div>
            </div>

            <!-- Q5 -->
            <div class="question-block">
                <h5 class="question-title">5. What does 2FA stand for?</h5>
                <div class="option-card">
                    <input type="radio" name="q5" value="wrong" id="q5a" required>
                    <label for="q5a">Two-File Access</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q5" value="wrong" id="q5b">
                    <label for="q5b">Two-Folder Authorization</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q5" value="correct" id="q5c">
                    <label for="q5c">Two-Factor Authentication</label>
                </div>
            </div>

            <!-- Q6 -->
            <div class="question-block">
                <h5 class="question-title">6. What is a Firewall used for?</h5>
                <div class="option-card">
                    <input type="radio" name="q6" value="correct" id="q6a" required>
                    <label for="q6a">To monitor and filter incoming and outgoing network traffic based on security rules</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q6" value="wrong" id="q6b">
                    <label for="q6b">To prevent physical fires in server rooms</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q6" value="wrong" id="q6c">
                    <label for="q6c">To delete old files and clean up hard drive space</label>
                </div>
            </div>

            <!-- Q7 -->
            <div class="question-block">
                <h5 class="question-title">7. Why are software updates and patches crucial for online safety?</h5>
                <div class="option-card">
                    <input type="radio" name="q7" value="wrong" id="q7a" required>
                    <label for="q7a">They make the interface look more modern</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q7" value="correct" id="q7b">
                    <label for="q7b">They fix known security vulnerabilities that hackers could exploit</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q7" value="wrong" id="q7c">
                    <label for="q7c">They permanently stop all types of malware</label>
                </div>
            </div>

            <!-- Q8 -->
            <div class="question-block">
                <h5 class="question-title">8. What is Ransomware?</h5>
                <div class="option-card">
                    <input type="radio" name="q8" value="wrong" id="q8a" required>
                    <label for="q8a">Software that automatically deletes all files upon installation</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q8" value="wrong" id="q8b">
                    <label for="q8b">A tool used by law enforcement to track criminals</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q8" value="correct" id="q8c">
                    <label for="q8c">Malware that encrypts a victim's files and demands payment to restore access</label>
                </div>
            </div>

            <!-- Q9 -->
            <div class="question-block">
                <h5 class="question-title">9. What is the primary benefit of using a VPN (Virtual Private Network)?</h5>
                <div class="option-card">
                    <input type="radio" name="q9" value="correct" id="q9a" required>
                    <label for="q9a">It encrypts your internet connection and hides your IP address</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q9" value="wrong" id="q9b">
                    <label for="q9b">It guarantees 100% protection against all viruses</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q9" value="wrong" id="q9c">
                    <label for="q9c">It completely removes all advertisements from web pages</label>
                </div>
            </div>

            <!-- Q10 -->
            <div class="question-block">
                <h5 class="question-title">10. What is "Social Engineering" in the context of cybersecurity?</h5>
                <div class="option-card">
                    <input type="radio" name="q10" value="wrong" id="q10a" required>
                    <label for="q10a">Building social media platforms like Facebook</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q10" value="correct" id="q10b">
                    <label for="q10b">Manipulating individuals into revealing confidential information or performing actions</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q10" value="wrong" id="q10c">
                    <label for="q10c">Analyzing user engagement on social networks</label>
                </div>
            </div>

            <!-- Q11 -->
            <div class="question-block">
                <h5 class="question-title">11. What does a DDoS attack attempt to do?</h5>
                <div class="option-card">
                    <input type="radio" name="q11" value="wrong" id="q11a" required>
                    <label for="q11a">Steal passwords from a database silently</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q11" value="wrong" id="q11b">
                    <label for="q11b">Install keyloggers on individual computers</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q11" value="correct" id="q11c">
                    <label for="q11c">Overwhelm a server or network with traffic to make it unavailable to users</label>
                </div>
            </div>

            <!-- Q12 -->
            <div class="question-block">
                <h5 class="question-title">12. Which protocol ensures secure, encrypted communication between a web browser and a website?</h5>
                <div class="option-card">
                    <input type="radio" name="q12" value="wrong" id="q12a" required>
                    <label for="q12a">HTTP</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q12" value="wrong" id="q12b">
                    <label for="q12b">FTP</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q12" value="correct" id="q12c">
                    <label for="q12c">HTTPS</label>
                </div>
            </div>

            <!-- Q13 -->
            <div class="question-block">
                <h5 class="question-title">13. What is the "Principle of Least Privilege"?</h5>
                <div class="option-card">
                    <input type="radio" name="q13" value="wrong" id="q13a" required>
                    <label for="q13a">Giving all employees administrator access for convenience</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q13" value="correct" id="q13b">
                    <label for="q13b">Giving users only the minimum access rights necessary to perform their job functions</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q13" value="wrong" id="q13c">
                    <label for="q13c">Removing all passwords to improve workflow efficiency</label>
                </div>
            </div>

            <!-- Q14 -->
            <div class="question-block">
                <h5 class="question-title">14. What constitutes an "Insider Threat"?</h5>
                <div class="option-card">
                    <input type="radio" name="q14" value="wrong" id="q14a" required>
                    <label for="q14a">A hacker attacking from another country</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q14" value="correct" id="q14b">
                    <label for="q14b">A security risk originating from within the targeted organization (e.g., an employee)</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q14" value="wrong" id="q14c">
                    <label for="q14c">A computer virus downloaded via torrents</label>
                </div>
            </div>

            <!-- Q15 -->
            <div class="question-block">
                <h5 class="question-title">15. What is the main purpose of data encryption?</h5>
                <div class="option-card">
                    <input type="radio" name="q15" value="correct" id="q15a" required>
                    <label for="q15a">To scramble data so it remains unreadable to unauthorized users without a decryption key</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q15" value="wrong" id="q15b">
                    <label for="q15b">To permanently delete data from a hard drive</label>
                </div>
                <div class="option-card">
                    <input type="radio" name="q15" value="wrong" id="q15c">
                    <label for="q15c">To automatically back up data to a cloud server</label>
                </div>
            </div>

            <div class="text-center mt-5">
                <button type="submit" class="btn btn-primary btn-submit-test text-white w-100 fw-bold">
                    Submit Assessment <i class="fa-solid fa-paper-plane ms-2"></i>
                </button>
            </div>
        </form>
    </div>

</div>

<!-- CONGRATULATIONS CELEBRATION MODAL (Success) -->
<div class="modal fade celebration-modal" id="congratsCreditsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 text-center">
            <div class="modal-body p-2">
                
                <div class="celebration-badge mb-3">
                    <i class="fa-solid fa-trophy fs-2"></i>
                </div>

                <h3 class="fw-bold text-dark mb-2" style="font-weight: 800;">Congratulations! 🎉</h3>
                <p class="text-muted fs-6 mb-1">You have successfully passed the assessment!</p>
                <p class="fw-bold text-primary mb-3" id="successScoreDisplay"></p>

                <div class="credit-reward-box mb-4">
                    <span class="text-uppercase fw-bold text-success d-block small mb-1" style="letter-spacing: 1px;">Reward Added</span>
                    <span class="fs-3 fw-bold text-success d-flex align-items-center justify-content-center gap-2">
                        +10 Credits <i class="fa-solid fa-coins text-warning"></i>
                    </span>
                </div>

                <div>
                    <button type="button" id="confirmSubmitBtn" class="btn btn-claim-rewards">
                        Awesome, Let's Continue! <i class="fa-solid fa-arrow-right ms-1"></i>
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- FAILURE MODAL (Try Again) -->
<div class="modal fade failure-modal" id="failureModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 text-center">
            <div class="modal-body p-2">
                
                <div class="failure-badge mb-3">
                    <i class="fa-solid fa-xmark fs-2"></i>
                </div>

                <h3 class="fw-bold text-dark mb-2" style="font-weight: 800;">Oops! Try Again 😕</h3>
                <p class="text-muted fs-6 mb-1">Your score is below the passing mark.</p>
                <p class="text-danger mb-2">You must answer at least 10 questions correctly to pass.</p>
                <p class="fw-bold text-danger mb-4" id="failureScoreDisplay"></p>

                <div>
                    <button type="button" class="btn btn-retry" data-bs-dismiss="modal">
                        Review & Retry <i class="fa-solid fa-rotate-right ms-1"></i>
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
<script>
    document.getElementById('quizForm').addEventListener('submit', function(e) {
        e.preventDefault(); 

        let score = 0;
        const totalQuestions = 15;
        const passingScore = 10;

        for (let i = 1; i <= totalQuestions; i++) {
            const answer = document.querySelector(`input[name="q${i}"]:checked`)?.value;
            if (answer === 'correct') {
                score++;
            }
        }

        if (score >= passingScore) {
            document.getElementById('successScoreDisplay').innerText = `Your Score: ${score} / ${totalQuestions}`;

            var duration = 3 * 1000;
            var end = Date.now() + duration;

            (function frame() {
                confetti({
                    particleCount: 7,
                    angle: 60,
                    spread: 60,
                    origin: { x: 0, y: 0.7 }
                });
                confetti({
                    particleCount: 7,
                    angle: 120,
                    spread: 60,
                    origin: { x: 1, y: 0.7 }
                });

                if (Date.now() < end) {
                    requestAnimationFrame(frame);
                }
            }());

            var congratsModal = new bootstrap.Modal(document.getElementById('congratsCreditsModal'));
            congratsModal.show();

            document.getElementById('confirmSubmitBtn').onclick = function() {
                document.getElementById('quizForm').submit();
            };

        } else {
            document.getElementById('failureScoreDisplay').innerText = `Your Score: ${score} / ${totalQuestions}`;
            var failModal = new bootstrap.Modal(document.getElementById('failureModal'));
            failModal.show();
        }
    });
</script>
@endsection