    @php 
        $menuData  = $info['menuData'];
    @endphp

    <nav class="mm">

        <div class="menu-header" id="btnToggleNav">
            <button id="btnToggle" class="hamburger">
                <span></span>
            </button>
            <span class="menu-text">เมนูแยกตามส่วนงาน</span>
        </div>

        <div class="sidenav" id="sideNav">

            @foreach ($menuData as $index => $group)
                @if ($index !== 0)
                    <div>
                        <span>{{ $group['name'] }}</span>
                        <ul>
                            @foreach ($group['departments'] as $dept)
                                <li>
                                    <div class="sub-toggle">

                                        @if ( $info['userLevel'] == 4 || $info['userLevel'] == 5 )

                                            <a href="{{ route('report.branch', ['branch_id' => $group['branch_id']])}}">
                                                <span style="color: white">{{ $dept }}</span>
                                            </a>

                                        @else

                                            <a href="{{ $info['userId'] == $group['branch_id'] ? route('report.branch', ['branch_id' => $group['branch_id']]) : 'javascript:void(0)' }}"
                                                class="{{ $info['userId'] != $group['branch_id'] ? 'disabled' : '' }}"
                                                style="{{ $info['userId'] != $group['branch_id'] ? 'pointer-events: none; opacity: 0.5;' : '' }}">
                                                    <span style="color: white">{{ $dept }}</span>
                                            </a>


                                        @endif

                                        
                                        @if (!empty($group['sub_department']))
                                            <span class="sub-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    fill="currentColor" class="lucide lucide-chevron-right"
                                                    viewBox="0 0 24 24">
                                                    <path d="M9 18l6-6-6-6"></path>
                                                </svg>
                                            </span>
                                        @endif
                                    </div>

                                    {{-- @if (!empty($group['sub_department']))
                                        <ul class="sub-menu">
                                            @foreach ($group['sub_department'] as $sub)
                                                @if (!empty($sub))
                                                    <a href="{{ route('report.branch', ['group_name' => $sub]) }}">
                                                        <a href="{{ route('dashboard.group_10',['group_name' => $dept , 'region_id' => $group['region_id'] ])}}">
                                                        <li class="sub-item">
                                                            - {{ $sub }}
                                                        </li>
                                                    </a>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @endif --}}
                                </li>
                            @endforeach
                        </ul>

                    </div>
                @endif
            @endforeach

            <div class="first-row">
                <span>{{ $menuData[0]['name'] }}</span>
                <ul class="col-4">
                    @foreach ($menuData[0]['departments'] as $dept)

                        @if ( $info['userLevel'] == 4 || $info['userLevel'] == 5 )

                            <a href="{{ route('report.branch', ['branch_id' => $dept['branch_id']])}}">
                                <li>
                                    {{ $dept['name'] }}
                                    @if (!empty($dept['sub_department']))
                                        <ul style="margin-left: 16px;">
                                            @foreach ($dept['sub_department'] as $sub)
                                                <li class="sub-item">
                                                    {{ $sub }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            </a>


                        @else
                
                            <a href="{{ $info['userId'] == $dept['branch_id'] ? route('report.branch', ['branch_id' => $dept['branch_id']]) : 'javascript:void(0)' }}"
                                class="{{ $info['userId'] != $dept['branch_id'] ? 'disabled' : '' }}"
                                style="{{ $info['userId'] != $dept['branch_id'] ? 'pointer-events: none; opacity: 0.5;' : '' }}">
                                
                                <li>
                                    {{ $dept['name'] }}
                                    @if (!empty($dept['sub_department']))
                                        <ul style="margin-left: 16px;">
                                            @foreach ($dept['sub_department'] as $sub)
                                                <li class="sub-item">
                                                    {{ $sub }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            </a>

                        @endif

                    @endforeach
                </ul>

            </div>
        </div>
        
    </nav>

    <script>
        const btnToggle = document.getElementById('btnToggle');

        document.getElementById('btnToggleNav').addEventListener('click', function() {
            btnToggle.classList.toggle('active');
            this.classList.toggle('active');
        });
    </script>