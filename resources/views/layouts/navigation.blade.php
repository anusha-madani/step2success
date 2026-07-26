<!-- Clean Exact Design Navbar -->
<nav style="background-color: #ffffff; width: 100%; border-bottom: 1px solid #e5e7eb; padding: 15px 0; font-family: system-ui, -apple-system, sans-serif;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; align-items: center; justify-content: space-between;">
        
        <!-- STEP2 SUCCESS Brand Logo -->
        <div>

            <a href="/" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 20px; font-weight: 800; letter-spacing: 0.5px; color: #111827;">
    <img src="{{ asset('images/logooo.jpg') }}" alt="Step2Success Logo" style="height: 40px; width: auto; display: block; object-fit: contain;">
    <span>STEP2 <span style="color: #004aad;">SUCCESS</span></span>
</a>
        </div>

        <!-- Navigation Links -->
        <div style="display: flex; align-items: center; gap: 24px;">
            <a href="{{ Route::has('home') ? route('home') : '/' }}" 
               class="nav-link-item {{ request()->is('/') ? 'active-link' : '' }}">
               HOME
            </a>
            
            <a href="{{ Route::has('career') ? route('career') : '#' }}" 
               class="nav-link-item {{ request()->is('career*') ? 'active-link' : '' }}">
               CAREER COUNSELING
            </a>
            
            <a href="{{ Route::has('user.courses.index') ? route('user.courses.index') : '/courses' }}" 
               class="nav-link-item {{ request()->is('courses*') || request()->is('course*') ? 'active-link' : '' }}">
               COURSES
            </a>
            
            <a href="{{ Route::has('internships.index') ? route('internships.index') : '/internships' }}"
   class="nav-link-item {{ request()->is('internships*') ? 'active-link' : '' }}">
    INTERNSHIPS
</a>
            
            <a href="{{ Route::has('builder') ? route('builder') : '#' }}" 
               class="nav-link-item {{ request()->is('builder*') ? 'active-link' : '' }}">
               RESUME BUILDER
            </a>
            
            <a href="{{ Route::has('about') ? route('about') : '#' }}" 
               class="nav-link-item {{ request()->is('about*') ? 'active-link' : '' }}">
               ABOUT US
            </a>

            <!-- Auth / Guest Conditional Logic -->
            @if(Auth::check())
                <!-- User Profile & Credits Area -->
                <div style="display: flex; align-items: center; gap: 12px; margin-left: 10px;">
                  
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold" id="nav-user-credits">
                        🟡 Credits: {{ Auth::check() ? Auth::user()->fresh()->credits : 0 }}
                    </span>

                    <!-- Profile Dropdown Container -->
                    <div style="position: relative; display: inline-block;">
                        <!-- Profile Circle Click Trigger -->
                        <div id="userProfileDropdownTrigger" style="width: 36px; height: 36px; border-radius: 50%; background-color: #004aad; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; cursor: pointer; user-select: none;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <!-- Dropdown Menu Box (Exact Design match from Image 1) -->
                        <div id="userProfileDropdownMenu" style="display: none; position: absolute; right: 0; top: 48px; width: 220px; background-color: #ffffff; border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); border: 1px solid #f3f4f6; padding: 16px; z-index: 9999;">
                            
                            <!-- User Details -->
                            <div style="margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #f3f4f6;">
                                <div style="font-size: 12px; color: #6b7280; font-weight: 500;">Signed in as</div>
                                <div style="font-size: 14px; font-weight: 700; color: #111827; margin-top: 2px;">{{ Auth::user()->name }}</div>
                                <div style="font-size: 12px; color: #004aad; font-weight: 600; margin-top: 2px;">
                                    {{ Auth::user()->role ?? 'Student' }}
                                </div>
                            </div>

                            <!-- My Courses Link -->
                            <a href="/my-courses"
                               style="display: flex; align-items: center; gap: 10px; padding: 8px 0; color: #374151; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: color 0.2s;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#004aad" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                </svg>
                                My Courses
                            </a>

                            <!-- My Profile Link -->
                            <a href="{{ Route::has('profile') ? route('profile') : '#' }}" 
                               style="display: flex; align-items: center; gap: 10px; padding: 8px 0; color: #374151; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: color 0.2s;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#004aad" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                My Profile
                            </a>

                            <div style="border-top: 1px solid #f3f4f6; margin-top: 8px; padding-top: 8px;">
                                <!-- Logout Form -->
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; width: 100%; text-align: left; display: flex; align-items: center; gap: 10px; padding: 6px 0; color: #ef4444; font-size: 13.5px; font-weight: 700; cursor: pointer;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                            <polyline points="16 17 21 12 16 7"></polyline>
                                            <line x1="21" y1="12" x2="9" y2="12"></line>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>

                </div>
            @else
                <!-- Rounded Outlined LOGIN / REGISTER Button (Exact Image Match) -->
                <a href="{{ route('login') }}" 
                   style="text-decoration: none; font-size: 13px; font-weight: 600; color: #004aad; border: 1.5px solid #93c5fd; padding: 8px 18px; border-radius: 8px; text-transform: uppercase; letter-spacing: 0.5px; transition: all 0.2s;">
                   LOGIN/REGISTER
                </a>
            @endif
        </div>

    </div>
</nav>

<!-- Styles for Dynamic Hover & Active State -->
<style>
    .nav-link-item {
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        color: #4b5563;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: color 0.2s ease, font-weight 0.2s ease;
    }

    /* Hover State */
    .nav-link-item:hover {
        color: #004aad !important;
    }

    /* Active Page State */
    .nav-link-item.active-link {
        color: #004aad !important;
        font-weight: 700 !important;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Existing Credits Logic
        const authUserId = "{{ Auth::id() }}";
        if (authUserId) {
            const storedCredits = localStorage.getItem('user_credits_' + authUserId);
            const navCreditElement = document.getElementById('nav-user-credits');
            if (storedCredits !== null && navCreditElement) {
                navCreditElement.innerText = storedCredits;
            }
        }

        // Toggle Profile Dropdown
        const trigger = document.getElementById('userProfileDropdownTrigger');
        const menu = document.getElementById('userProfileDropdownMenu');

        if (trigger && menu) {
            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
            });

            document.addEventListener('click', function(e) {
                if (!menu.contains(e.target) && e.target !== trigger) {
                    menu.style.display = 'none';
                }
            });
        }
    });
</script>