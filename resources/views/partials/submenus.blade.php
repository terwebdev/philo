@foreach ($subMenus as $subMenu)
    <li class="nav-item">
        <a class="nav-link collapsed sub-menu" 
           data-bs-toggle="collapse" 
           href="#sub-menu-{{ $subMenu->id }}" 
           aria-expanded="false">
            <i class="bx bx-chevron-right"></i>
            <span>{{ $subMenu->name }}</span> 
        </a>

        <ul id="sub-menu-{{ $subMenu->id }}" class="nav-content collapse" data-bs-parent="#menu-group-{{ $subMenu->group_number }}">
            {{-- คุณสามารถวนลูปดึงข้อมูลชั้นที่ 3 ที่นี่ หรือใช้ AJAX ซ้อนอีกชั้นก็ได้ --}}
            <li>
                <a href="#">
                    <i class="bx bx-chevron-right"></i>
                    <span>รายการที่ 3.1</span>
                </a>
            </li>
            {{-- ... รายการอื่น ๆ ในชั้นที่ 3 ... --}}
        </ul>
    </li>
@endforeach