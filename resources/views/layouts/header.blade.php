<nav class="app-header navbar navbar-expand bg-body"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
            <li class="nav-item"> <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i> </a> </li>
            {{-- <li class="nav-item d-none d-md-block"> <a href="#" class="nav-link">Home</a> </li>
            <li class="nav-item d-none d-md-block"> <a href="#" class="nav-link">Contact</a> </li> --}}
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"> <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                </a> </li>
            <li class="nav-item dropdown"> <a class="nav-link" data-bs-toggle="dropdown" href="#"> <i
                        class="bi bi-chat-text"></i> <span class="navbar-badge badge text-bg-danger">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end"> <a href="#" class="dropdown-item">

                        <div class="d-flex">
                            <div class="flex-shrink-0"> <img src="../../dist/assets/img/user1-128x128.jpg"
                                    alt="User Avatar" class="img-size-50 rounded-circle me-3"> </div>
                            <div class="flex-grow-1">
                                <h3 class="dropdown-item-title">
                                    Brad Diesel
                                    <span class="float-end fs-7 text-danger"><i class="bi bi-star-fill"></i></span>
                                </h3>
                                <p class="fs-7">Call me whenever you can...</p>
                                <p class="fs-7 text-secondary"> <i class="bi bi-clock-fill me-1"></i> 4 Hours
                                    Ago
                                </p>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-divider"></div> <a href="#" class="dropdown-item">
                        <div class="d-flex">
                            <div class="flex-shrink-0"> <img src="../../dist/assets/img/user8-128x128.jpg"
                                    alt="User Avatar" class="img-size-50 rounded-circle me-3"> </div>
                            <div class="flex-grow-1">
                                <h3 class="dropdown-item-title">
                                    John Pierce
                                    <span class="float-end fs-7 text-secondary"> <i class="bi bi-star-fill"></i>
                                    </span>
                                </h3>
                                <p class="fs-7">I got your message bro</p>
                                <p class="fs-7 text-secondary"> <i class="bi bi-clock-fill me-1"></i> 4 Hours
                                    Ago
                                </p>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-divider"></div> <a href="#" class="dropdown-item">

                        <div class="d-flex">

                            <div class="flex-grow-1">
                                <h3 class="dropdown-item-title">
                                    Nora Silvester
                                    <span class="float-end fs-7 text-warning"> <i class="bi bi-star-fill"></i>
                                    </span>
                                </h3>
                                <p class="fs-7">The subject goes here</p>
                                <p class="fs-7 text-secondary"> <i class="bi bi-clock-fill me-1"></i> 4 Hours
                                    Ago
                                </p>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-divider"></div> <a href="{{ url('chat') }}"
                        class="dropdown-item dropdown-footer">See All
                        Messages</a>
                </div>
            </li>





        </ul>

    </div>
</nav>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">

        <a href="./index.html" class="brand-link" style="text-align: center;">

            <span class="brand-text fw-light" style="font-weight: bold;">School</span>
        </a>

    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                @if (Auth::user()->user_type == 1)
                    <li class="nav-item"> <a href="{{ url('admin/dashboard') }}"
                            class="nav-link    @if (Request::segment(2) == 'dashboard') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a> </li>

                    <li class="nav-item "> <a href="{{ url('admin/account') }}"
                            class="nav-link    @if (Request::segment(2) == 'account') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Account</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('admin/admin/list') }}"
                            class="nav-link  @if (Request::segment(2) == 'admin') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Admin</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('admin/teacher/list') }}"
                            class="nav-link  @if (Request::segment(2) == 'teacher') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Teacher</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('admin/student/list') }}"
                            class="nav-link  @if (Request::segment(2) == 'student') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Student</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('admin/parent/list') }}"
                            class="nav-link  @if (Request::segment(2) == 'parent') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Parent</p>
                        </a> </li>


                    <li class="nav-item @if (Request::segment(2) == 'class' ||
                            Request::segment(2) == 'subject' ||
                            Request::segment(2) == 'assign_subject' ||
                            Request::segment(2) == 'class_timetable' ||
                            Request::segment(2) == 'assign_class_teacher') menu-is-opining menu-open @endif ">


                        <a href="#" class="nav-link @if (Request::segment(2) == 'class' ||
                                Request::segment(2) == 'subject' ||
                                Request::segment(2) == 'assign_subject' ||
                                Request::segment(2) == 'class_timetable' ||
                                Request::segment(2) == 'assign_class_teacher') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>

                                Academics
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"> <a href="{{ url('admin/class/list') }}"
                                    class="nav-link  @if (Request::segment(2) == 'class') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Class</p>
                                </a>
                            </li>


                            <li class="nav-item"> <a href="{{ url('admin/subject/list') }}"
                                    class="nav-link  @if (Request::segment(2) == 'subject') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Subjects</p>
                                </a> </li>


                            <li class="nav-item"> <a href="{{ url('admin/assign_subject/list') }}"
                                    class="nav-link  @if (Request::segment(2) == 'assign_subject') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Assign Subjects </p>
                                </a> </li>

                            <li class="nav-item"> <a href="{{ url('admin/class_timetable/list') }}"
                                    class="nav-link  @if (Request::segment(2) == 'class_timetable') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Class Timetable</p>
                                </a>
                            </li>

                            <li class="nav-item"> <a href="{{ url('admin/assign_class_teacher/list') }}"
                                    class="nav-link  @if (Request::segment(2) == 'assign_class_teacher') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Assign Class Teacher </p>
                                </a> </li>

                        </ul>
                    </li>

                    <li class="nav-item @if (Request::segment(2) == 'fess_collection') menu-is-opining menu-open @endif ">


                        <a href="#" class="nav-link @if (Request::segment(2) == 'fess_collection') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>

                                Fess Collection
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item"> <a href="{{ url('admin/fess_collection/collect_fess') }}"
                                    class="nav-link  @if (Request::segment(3) == 'collect_fess') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Collect Fess</p>
                                </a>
                            </li>

                            <li class="nav-item"> <a href="{{ url('admin/fess_collection/collect_fess_report') }}"
                                    class="nav-link  @if (Request::segment(3) == 'collect_fess_report') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Collect Fess Report</p>
                                </a>
                            </li>

                        </ul>
                    </li>



                    <li class="nav-item @if (Request::segment(2) == 'examination') menu-is-opining menu-open @endif ">
                        <a href="#" class="nav-link @if (Request::segment(2) == 'examination') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>
                                Examination
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"> <a href="{{ url('admin/examination/exam/list') }}"
                                    class="nav-link  @if (Request::segment(3) == 'exam') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Exam </p>
                                </a>
                            </li>

                            <li class="nav-item"> <a href="{{ url('admin/examination/exam_schedule') }}"
                                    class="nav-link  @if (Request::segment(3) == 'exam_schedule') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Exam Schedule</p>
                                </a>
                            </li>

                            <li class="nav-item"> <a href="{{ url('admin/examination/marks_rigester') }}"
                                    class="nav-link  @if (Request::segment(3) == 'marks_rigester') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Marks Rigester</p>
                                </a>
                            </li>


                            <li class="nav-item"> <a href="{{ url('admin/examination/marks_grade') }}"
                                    class="nav-link  @if (Request::segment(3) == 'marks_grade') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Marks Grade</p>
                                </a>
                            </li>


                        </ul>
                    </li>


                    <li class="nav-item @if (Request::segment(2) == 'attendance') menu-is-opining menu-open @endif ">


                        <a href="#" class="nav-link @if (Request::segment(2) == 'attendance') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>

                                Attendance
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item"> <a href="{{ url('admin/attendance/student') }}"
                                    class="nav-link  @if (Request::segment(3) == 'student') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Student Attendance </p>
                                </a>
                            </li>

                            <li class="nav-item"> <a href="{{ url('admin/attendance/report') }}"
                                    class="nav-link  @if (Request::segment(3) == 'report') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Attendance Report </p>
                                </a>
                            </li>




                        </ul>
                    </li>



                    <li class="nav-item @if (Request::segment(2) == 'communicate') menu-is-opining menu-open @endif ">


                        <a href="#" class="nav-link @if (Request::segment(2) == 'communicate') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>

                                Communicate
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item"> <a href="{{ url('admin/communicate/notice_board') }}"
                                    class="nav-link  @if (Request::segment(3) == 'notice_board') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Notice Board</p>
                                </a>
                            </li>

                        </ul>
                    </li>


                    <li class="nav-item @if (Request::segment(2) == 'homework') menu-is-opining menu-open @endif ">
                        <a href="#" class="nav-link @if (Request::segment(2) == 'homework') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>

                                Homework
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item"> <a href="{{ url('admin/homework/homework') }}"
                                    class="nav-link  @if (Request::segment(3) == 'homework') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Homework</p>
                                </a>
                            </li>

                            <li class="nav-item"> <a href="{{ url('admin/homework/homework_report') }}"
                                    class="nav-link  @if (Request::segment(3) == 'homework_report') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Homework Report</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item"> <a href="{{ url('admin/setting') }}"
                            class="nav-link  @if (Request::segment(2) == 'setting') active @endif ">
                            <i class="bi bi-speedometer"></i>
                            <p>Setting</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('admin/change_password') }}"
                            class="nav-link  @if (Request::segment(2) == 'change_password') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Change Password </p>
                        </a> </li>
                @elseif(Auth::user()->user_type == 2)
                    <li class="nav-item"> <a href="{{ url('teacher/dashboard') }}"
                            class="nav-link    @if (Request::segment(2) == 'dashboard') active @endif">
                            <i class="bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('teacher/account') }}"
                            class="nav-link    @if (Request::segment(2) == 'account') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Account</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('teacher/my_student') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_student') active @endif  ">
                            <i class="bi bi-person-circle"></i>
                            <p>My Student</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('teacher/my_class_subject') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_class_subject') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Class & Subject</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('teacher/my_exam_timetable') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_exam_timetable') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Exam TimeTable</p>
                        </a> </li>


                    <li class="nav-item"> <a href="{{ url('teacher/marks_register') }}"
                            class="nav-link    @if (Request::segment(2) == 'marks_register') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>Marks Register</p>
                        </a> </li>

                    <li class="nav-item @if (Request::segment(2) == 'attendance') menu-is-opining menu-open @endif ">


                        <a href="#" class="nav-link @if (Request::segment(2) == 'attendance') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>

                                Attendance
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item"> <a href="{{ url('teacher/attendance/student') }}"
                                    class="nav-link  @if (Request::segment(3) == 'exam') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Student Attendance </p>
                                </a>
                            </li>

                            <li class="nav-item"> <a href="{{ url('teacher/attendance/report') }}"
                                    class="nav-link  @if (Request::segment(3) == 'report') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Attendance Report </p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item @if (Request::segment(2) == 'homework') menu-is-opining menu-open @endif ">
                        <a href="#" class="nav-link @if (Request::segment(2) == 'homework') active @endif ">
                            <i class="nav-arrow bi bi-chevron-right"></i>
                            <p>
                                <i class="bi bi-list me-2"></i>

                                Homework
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item"> <a href="{{ url('teacher/homework/homework') }}"
                                    class="nav-link  @if (Request::segment(3) == 'homework') active @endif ">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Homework</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item"> <a href="{{ url('teacher/my_notice_board') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_notice_board') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Notice Board</p>
                        </a> </li>



                    <li class="nav-item"> <a href="{{ url('teacher/change_password') }}"
                            class="nav-link  @if (Request::segment(2) == 'change_password') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Change Password </p>
                        </a> </li>
                @elseif(Auth::user()->user_type == 3)
                    <li class="nav-item"> <a href="{{ url('student/dashboard') }}"
                            class="nav-link    @if (Request::segment(2) == 'dashboard') active @endif">
                            <i class="bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/account') }}"
                            class="nav-link    @if (Request::segment(2) == 'account') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Account</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/fees_collection') }}"
                            class="nav-link    @if (Request::segment(2) == 'fees_collection') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>Fess Collection</p>
                        </a> </li>


                    <li class="nav-item"> <a href="{{ url('student/my_subject') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_subject') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Subject</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/my_calender') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_calender') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Calender</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/my_timetable') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_timetable') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My TimeTable</p>
                        </a> </li>


                    <li class="nav-item"> <a href="{{ url('student/my_exam_timetable') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_exam_timetable') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Exam TimeTable</p>
                        </a> </li>


                    <li class="nav-item"> <a href="{{ url('student/my_exam_result') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_exam_result') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Exam Result</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/my_attendance') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_attendance') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Attendance</p>
                        </a> </li>


                    <li class="nav-item"> <a href="{{ url('student/my_notice_board') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_notice_board') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Notice Board</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/my_homework') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_homework') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Homework</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/my_submit_homework') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_submit_homework') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Submitted Homework</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('student/change_password') }}"
                            class="nav-link  @if (Request::segment(2) == 'change_password') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Change Password </p>
                        </a> </li>
                @elseif(Auth::user()->user_type == 4)
                    <li class="nav-item"> <a href="{{ url('parent/dashboard') }}"
                            class="nav-link    @if (Request::segment(2) == 'dashboard') active @endif">
                            <i class="bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('parent/account') }}"
                            class="nav-link    @if (Request::segment(2) == 'account') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Account</p>
                        </a> </li>


                    <li class="nav-item"> <a href="{{ url('parent/my_student') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_student') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Student</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('parent/my_notice_board') }}"
                            class="nav-link    @if (Request::segment(2) == 'my_notice_board') active @endif  ">
                            <i class="bi bi-speedometer"></i>
                            <p>My Notice Board</p>
                        </a> </li>

                    <li class="nav-item"> <a href="{{ url('parent/change_password') }}"
                            class="nav-link  @if (Request::segment(2) == 'change_password') active @endif ">
                            <i class="bi bi-person-circle"></i>
                            <p>Change Password </p>
                        </a> </li>
                @endif


                <li class="nav-item"> <a href="{{ route('logout') }}" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i>
                        <p>Logout</p>
                    </a> </li>
            </ul>
        </nav>
    </div>
</aside>
