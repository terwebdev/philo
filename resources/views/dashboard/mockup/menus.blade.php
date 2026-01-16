    <nav class="mm">
        
        <div class="menu-header" id="btnToggleNav">
            <button id="btnToggle" class="hamburger">
                <span></span>
            </button>
            <span class="menu-text">เมนูแยกตามส่วนงาน</span>
        </div>

        <div class="sidenav" id="sideNav">

            @foreach($menuData as $index => $group)
                @if($index !== 0)
                    <div>
                        <span>{{ $group['name'] }}</span>
                        <ul>
                        @foreach($group['departments'] as $dept)
                            <li>
                                <div class="sub-toggle">
                                    <span>{{ $dept }}</span>
                                    @if(!empty($group['sub_department']))
                                        <span class="sub-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="lucide lucide-chevron-right" viewBox="0 0 24 24">
                                            <path d="M9 18l6-6-6-6"></path>
                                        </svg>
                                        </span>
                                    @endif
                                </div>

                                @if(!empty($group['sub_department']))
                                    <ul class="sub-menu">
                                        @foreach($group['sub_department'] as $sub)
                                            @if(!empty($sub))
                                                <a href="{{ route('dashboard.group',['group_name' => $sub])}}">
                                                {{-- <a href="{{ route('dashboard.group_10',['group_name' => $dept , 'region_id' => $group['region_id'] ])}}"> --}}
                                                    <li class="sub-item">
                                                        - {{ $sub }}
                                                    </li>
                                                </a>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    </div>
                @endif
            @endforeach

            <div class="first-row">
                <span>{{ $menuData[0]['name'] }}</span>
                <ul class="col-4">
                    @foreach($menuData[0]['departments'] as $dept)
                        <a href="{{ route('dashboard.group_10',['group_name' => $dept , 'region_id' => 10 ])}}">
                            <li>
                                {{ $dept }}
                                @if(!empty($menuData[0]['sub_department']))
                                    <ul style="margin-left: 16px;">
                                        @foreach($menuData[0]['sub_department'] as $sub)
                                            @if(!empty($sub))
                                                
                                                <li class="sub-item">
                                                    {{ $sub }}
                                                </li>
                                                
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        </a>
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