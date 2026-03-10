<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <!-- Centered Circular Logo -->
        <div class="logo-container-centered">
            <img src="{{ asset('template/dist/img/bilbao.png') }}" alt="Bilbao Logo" class="circular-logo">
        </div>

        <!-- System Title & Subtitle below logo -->
        <div class="system-info">
            <div class="system-title">BILBAO UYBICO NHS</div>
        </div>
    </div>

    <!-- Navigation Sections -->
    <nav class="sidebar-nav">
        <!-- Main Navigation -->
        <div class="nav-section">
            <div class="nav-section-title">MAIN NAVIGATION</div>

            <!-- Dashboard Link for All Roles -->
            <a href="{{
                Auth::user()->role === 'Administrator' ? route('admin.dashboard') :
                (Auth::user()->role === 'Teacher' ? route('teacher.dashboard') : route('student.dashboard'))
            }}"
               class="nav-link {{
                   request()->routeIs('admin.dashboard') ||
                   request()->routeIs('teacher.dashboard') ||
                   request()->routeIs('student.dashboard') ? 'active' : ''
               }}">
                <div class="nav-icon">🏠</div>
                <span class="nav-text">Dashboard</span>
            </a>

            <!-- Administrator Main Navigation -->
            @if(Auth::user()->role === 'Administrator')
            <a href="{{ route('admin.enrollment') }}" class="nav-link {{ request()->routeIs('admin.enrollment') ? 'active' : '' }}">
                <div class="nav-icon">👨‍🎓</div>
                <span class="nav-text">Student Enrollment</span>
            </a>
            <a href="{{ route('admin.teachers') }}" class="nav-link {{ request()->routeIs('admin.teachers') ? 'active' : '' }}">
                <div class="nav-icon">👨‍🏫</div>
                <span class="nav-text">Teachers</span>
            </a>
            <a href="{{ route('admin.subjects') }}" class="nav-link {{ request()->routeIs('admin.subjects') ? 'active' : '' }}">
                <div class="nav-icon">📚</div>
                <span class="nav-text">Subjects</span>
            </a>
            <a href="{{ route('admin.coreValues') }}" class="nav-link {{ request()->routeIs('admin.coreValues') ? 'active' : '' }}">
                <div class="nav-icon">❤️</div>
                <span class="nav-text">Core Values</span>
            </a>
            @endif

            <!-- Teacher-specific Links -->
            @if(Auth::user()->role === 'Teacher')
            <a href="{{ route('teacher.enrolled-students') }}" class="nav-link {{ request()->routeIs('teacher.enrolled-students') ? 'active' : '' }}">
                <div class="nav-icon">👨‍🎓</div>
                <span class="nav-text">Enrolled Students</span>
            </a>
            <a href="{{ route('teacher.t-subjects') }}" class="nav-link {{ request()->routeIs('teacher.t-subjects') ? 'active' : '' }}">
                <div class="nav-icon">📚</div>
                <span class="nav-text">Subjects</span>
            </a>
            <a href="{{ route('teacher.t-grades') }}" class="nav-link {{ request()->routeIs('teacher.t-grades') ? 'active' : '' }}">
                <div class="nav-icon">📝</div>
                <span class="nav-text">Grades</span>
            </a>
            <a href="{{ route('teacher.t-advisory') }}" class="nav-link {{ request()->routeIs('teacher.t-advisory') ? 'active' : '' }}">
                <div class="nav-icon">🧑‍🏫</div>
                <span class="nav-text">Advisory</span>
            </a>
            @endif

            <!-- Student-specific Links -->
            @if(Auth::user()->role === 'Student')
            <a href="{{ route('student.s-grades') }}" class="nav-link {{ request()->routeIs('student.s-grades') ? 'active' : '' }}">
                <div class="nav-icon">📊</div>
                <span class="nav-text">Grades</span>
            </a>

            <a href="{{ route('student.s-subjects') }}" class="nav-link {{ request()->routeIs('student.s-subjects') ? 'active' : '' }}">
                <div class="nav-icon">📚</div>
                <span class="nav-text">Subjects & Teachers</span>
            </a>
            @endif
        </div>

        <!-- Reports Section -->
        @if(Auth::user()->role === 'Administrator' || Auth::user()->role === 'Teacher')
            <div class="nav-section">
                <div class="nav-section-title">REPORTS</div>

                <!-- Administrator Reports -->
                @if(Auth::user()->role === 'Administrator')
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                    <div class="nav-icon">📑</div>
                    <span class="nav-text">Reports</span>
                </a>
                @endif

                <!-- Teacher Reports -->
                @if(Auth::user()->role === 'Teacher')
                <a href="{{ route('teacher.t-reports') }}" class="nav-link {{ request()->routeIs('teacher.t-reports') ? 'active' : '' }}">
                    <div class="nav-icon">📑</div>
                    <span class="nav-text">Reports</span>
                </a>
                @endif
            </div>
        @endif

        <!-- System Settings - Administrator Only -->
        @if(Auth::user()->role === 'Administrator')
        <div class="nav-section">
            <div class="nav-section-title">SYSTEM SETTINGS</div>
            <a href="{{ route('users.userslist') }}" class="nav-link {{ request()->routeIs('users.userslist') ? 'active' : '' }}">
                <div class="nav-icon">👥</div>
                <span class="nav-text">User Management</span>
            </a>
            <a href="{{ route('admin.gradelevel') }}" class="nav-link {{ request()->routeIs('admin.gradelevel') ? 'active' : '' }}">
                <div class="nav-icon">🏫</div>
                <span class="nav-text">Grade Level & Section Management</span>
            </a>
            <a href="{{ route('admin.tracks') }}" class="nav-link {{ request()->routeIs('admin.tracks') ? 'active' : '' }}">
                <div class="nav-icon">🧭</div>
                <span class="nav-text">Track Management</span>
            </a>
            {{--
            <a href="{{ route('admin.backup.index') }}" class="nav-link {{ request()->routeIs('admin.backup.*') ? 'active' : '' }}">
                <div class="nav-icon">🔄</div>
                <span class="nav-text">Backup & Restore</span>
            </a>
            --}}
        </div>
        @endif
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="user-profile">
            <div class="user-avatar-small" style="background: linear-gradient(135deg, #A00028, #8B0022)">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="user-info-small">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role" style="color: #A00028">
                    {{ Auth::user()->role }}
                </div>
            </div>
        </div>
    </div>
</aside>
