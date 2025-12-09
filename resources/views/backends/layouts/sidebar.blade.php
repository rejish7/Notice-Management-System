<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? '' : 'collapsed' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.faculties.*') ? '' : 'collapsed' }}" data-bs-target="#faculty-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people"></i><span>Faculty Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="faculty-nav" class="nav-content collapse {{ request()->routeIs('admin.faculties.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.faculties.create') }}" class="{{ request()->routeIs('admin.faculties.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Faculty</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.faculties.index') }}" class="{{ request()->routeIs('admin.faculties.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Faculties</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Faculty Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.subjects.*') ? '' : 'collapsed' }}"
                data-bs-target="#components-subjects"
                data-bs-toggle="collapse"
                href="#"
                aria-expanded="{{ request()->routeIs('admin.subjects.*') ? 'true' : 'false' }}">
                <i class="bi bi-book"></i><span>Subjects</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-subjects" class="nav-content collapse {{ request()->routeIs('admin.subjects.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.subjects.index') }}" class="{{ request()->routeIs('admin.subjects.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Subjects</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.subjects.create') }}" class="{{ request()->routeIs('admin.subjects.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Add New</span>
                    </a>
                </li>

            </ul>
        </li><!-- End Subjects Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.syllabus.*') ? '' : 'collapsed' }}"
                data-bs-target="#components-syllabus"
                data-bs-toggle="collapse"
                href="#"
                aria-expanded="{{ request()->routeIs('admin.syllabus.*') ? 'true' : 'false' }}">
                <i class="bi bi-journal-text"></i><span>Syllabus</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-syllabus" class="nav-content collapse {{ request()->routeIs('admin.syllabus.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.syllabus.select-faculty') }}" class="{{ request()->routeIs('admin.syllabus.select-faculty') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Select Faculty</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.syllabus.index') }}" class="{{ request()->routeIs('admin.syllabus.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Syllabus</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Syllabus Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.notices.*') ? '' : 'collapsed' }}" data-bs-target="#notice-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bell"></i><span>Notice Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="notice-nav" class="nav-content collapse {{ request()->routeIs('admin.notices.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.notices.create') }}" class="{{ request()->routeIs('admin.notices.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Notice</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.notices.index') }}" class="{{ request()->routeIs('admin.notices.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Notices</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Notice Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.question-bank.*') ? '' : 'collapsed' }}" data-bs-target="#question-bank-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-book"></i><span>Question Bank Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="question-bank-nav" class="nav-content collapse {{ request()->routeIs('admin.question-bank.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.question-bank.create') }}" class="{{ request()->routeIs('admin.question-bank.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Question</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.question-bank.index') }}" class="{{ request()->routeIs('admin.question-bank.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Questions</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Question Bank Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.results.*') ? '' : 'collapsed' }}" data-bs-target="#results-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bar-chart"></i><span>Results Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="results-nav" class="nav-content collapse {{ request()->routeIs('admin.results.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.results.create') }}" class="{{ request()->routeIs('admin.results.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Result</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.results.index') }}" class="{{ request()->routeIs('admin.results.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Results</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Results Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.ads.*') ? '' : 'collapsed' }}" data-bs-target="#ads-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-badge-ad"></i><span>Ads Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="ads-nav" class="nav-content collapse {{ request()->routeIs('admin.ads.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.ads.create') }}" class="{{ request()->routeIs('admin.ads.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Ad</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.ads.index') }}" class="{{ request()->routeIs('admin.ads.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Ads</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Ads Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.entrances.*') ? '' : 'collapsed' }}" data-bs-target="#entrance-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-door-open"></i><span>Entrance Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="entrance-nav" class="nav-content collapse {{ request()->routeIs('admin.entrances.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.entrances.create') }}" class="{{ request()->routeIs('admin.entrances.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Entrance</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.entrances.index') }}" class="{{ request()->routeIs('admin.entrances.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Entrances</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Entrance Nav -->

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.admission.*') ? '' : 'collapsed' }}" data-bs-target="#admissions-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-plus"></i><span>Admissions Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="admissions-nav" class="nav-content collapse {{ request()->routeIs('admin.admission.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.admission.create') }}" class="{{ request()->routeIs('admin.admission.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Admission</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.admission.index') }}" class="{{ request()->routeIs('admin.admission.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Admissions</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Admissions Nav -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.notes.*') ? '' : 'collapsed' }}" data-bs-target="#notes-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-journal-text"></i><span>Notes Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="notes-nav" class="nav-content collapse {{ request()->routeIs('admin.notes.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.notes.create') }}" class="{{ request()->routeIs('admin.notes.create') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>Create Note</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.notes.index') }}" class="{{ request()->routeIs('admin.notes.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Notes</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Notes Nav -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.newsletter-subscribers.*') ? '' : 'collapsed' }}" data-bs-target="#newsletter-subscribers-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-envelope"></i>
                <span>Newsletter-subscribers</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="newsletter-subscribers-nav" class="nav-content collapse {{ request()->routeIs('admin.newsletter-subscribers.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">

                <li>
                    <a href="{{ route('admin.newsletter-subscribers.index') }}" class="{{ request()->routeIs('admin.newsletter-subscribers.index') ? 'active' : '' }}">
                        <i class="bi bi-circle"></i><span>All Newsletter-subscribers</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Newsletter-subscribers Nav -->

        <li class="nav-heading">Settings</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? '' : 'collapsed' }}" href="{{ route('admin.settings.index') }}">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
</aside>