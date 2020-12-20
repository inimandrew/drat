<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">

                <div class="nav-profile-image">
                    <img src="{{asset('assets/images/faces/face7.jpg')}}" alt="profile">
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">{{Auth::user()->firstname}} {{Auth::user()->lastname}} </span>
                    <span class="text-secondary text-small">Administrator</span>
                </div>


                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{route('admin_home')}}">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <span class="menu-title">Questions Management</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-worker menu-icon"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="{{route('category_page')}}">Category</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{route('new_question_page')}}">Add Questions</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{route('results')}}">
                <span class="menu-title">View Results</span>
                <i class="mdi mdi-chart-bar menu-icon"></i>
            </a>
        </li>

    </ul>


</nav>
