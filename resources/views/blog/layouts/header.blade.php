<header
    class=" u-border-no-bottom u-border-no-left u-border-no-right u-border-no-top u-clearfix u-header u-section-row-container"
    id="sec-7ba5" style="background-image: none">
    <div class="u-section-rows">
        <div class="u-section-row" data-animation-name="" data-animation-duration="0" data-animation-delay="0"
            data-animation-direction="">
            <div class="u-clearfix u-sheet u-sheet-2">
                <a href="#" class="u-enable-responsive u-image u-logo u-image-1" style="text-decoration: none;">
                    <h3 class="u-text u-text-palette-1-base u-font-montserrat u-text-2 m-0"
                        style="font-weight: 700; font-size: 1.8rem;">
                        My <span style="color: #333;">Blog</span>
                    </h3>
                </a>
                <nav class="u-dropdown-icon u-menu u-menu-dropdown u-offcanvas u-menu-1" data-responsive-from="MD"
                    role="navigation">
                    <div class="menu-collapse" style="font-size: 1rem; letter-spacing: 0px; font-weight: 600;">
                        <a class="u-button-style u-custom-active-border-color u-custom-border u-custom-border-color u-custom-borders u-custom-hover-border-color u-custom-left-right-menu-spacing u-custom-padding-bottom u-custom-text-color u-custom-text-hover-color u-custom-top-bottom-menu-spacing u-hamburger-link u-nav-link u-text-active-palette-1-dark-3 u-text-hover-palette-1-dark-3 u-text-palette-1-base"
                            href="#" tabindex="-1" aria-label="Open menu" aria-controls="338a">
                            <svg class="u-svg-link" viewBox="0 0 24 24">
                                <use xlink:href="#menu-hamburger"></use>
                            </svg>
                            <svg class="u-svg-content" version="1.1" id="menu-hamburger" viewBox="0 0 16 16" x="0px"
                                y="0px" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <rect y="1" width="16" height="2"></rect>
                                    <rect y="7" width="16" height="2"></rect>
                                    <rect y="13" width="16" height="2"></rect>
                                </g>
                            </svg>
                        </a>
                    </div>
                    <div class="u-custom-menu u-nav-container">
                        <ul class="u-nav u-spacing-30 u-unstyled u-nav-1" role="menubar">
                            <li class="u-nav-item" role="none"><a
                                    class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-light-1 u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90"
                                    href="/" style="padding: 6px 0px;" role="menuitem">Home</a>
                            </li>
                            <li class="u-nav-item" role="none"><a
                                    class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-light-1 u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90"
                                    style="padding: 6px 0px;" tabindex="-1" role="menuitem" aria-haspopup="true"
                                    aria-expanded="false">Categories</a>
                                <div class="u-nav-popup">
                                    <ul class="u-h-spacing-22 u-nav u-unstyled u-v-spacing-12" role="menu"
                                        aria-label="Pages menu">
                                        @foreach ($categories as $category)
                                            <li class="u-nav-item" role="none"><a
                                                    class="u-active-palette-1-light-3 u-button-style u-hover-palette-1-light-3 u-nav-link u-text-active-palette-1-base u-text-black u-text-hover-palette-1-base u-white"
                                                    href="/blog?category={{ $category->slug }}"
                                                    role="menuitem">{{ $category->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                            {{-- <li class="u-nav-item" role="none"><a
                                    class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-light-1 u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90"
                                    href="/#carousel_ce6e" style="padding: 6px 0px;" role="menuitem">Contact Us</a>
                            </li> --}}
                            <li class="u-nav-item" role="none"><a
                                    class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-light-1 u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90"
                                    href="/blog" style="padding: 6px 0px;" role="menuitem">All Blogs</a>
                            </li>
                            @if (auth()->user())
                                <li class="u-nav-item" role="none"><a
                                        class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-light-1 u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90"
                                        href="/admin" style="padding: 6px 0px;" role="menuitem">Admin</a>
                                </li>
                            @endif
                            <li class="u-nav-item" role="none">
                                @if (auth()->user())
                                    <form action="/logout" method="post">
                                        @csrf
                                        <button type="input"
                                            class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-light-1 u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90"
                                            style="padding: 6px 0px;" role="menuitem">Logout</button>
                                    </form>
                                @else
                                    <a class="u-border-2 u-border-active-palette-1-base u-border-hover-palette-1-light-1 u-border-no-left u-border-no-right u-border-no-top u-button-style u-nav-link u-text-active-palette-1-base u-text-grey-90 u-text-hover-grey-90"
                                        href="/login" style="padding: 6px 0px;" role="menuitem">Login</a>
                                @endif
                            </li>
                        </ul>
                    </div>
                    <div class="u-custom-menu u-nav-container-collapse" id="338a" role="region"
                        aria-label="Menu panel">
                        <div
                            class="u-black u-container-style u-inner-container-layout u-opacity u-opacity-95 u-sidenav">
                            <div class="u-inner-container-layout u-sidenav-overflow">
                                <div class="u-menu-close" tabindex="-1" aria-label="Close menu"></div>
                                <ul class="u-align-center u-nav u-popupmenu-items u-unstyled u-nav-3">
                                    <li class="u-nav-item"><a class="u-button-style u-nav-link"
                                            href="/">Home</a>
                                    </li>
                                    <li class="u-nav-item"><a class="u-button-style u-nav-link">Categories</a>
                                        <div class="u-nav-popup">
                                            <ul class="u-h-spacing-22 u-nav u-unstyled u-v-spacing-12">
                                                @foreach ($categories as $category)
                                                    <li class="u-nav-item"><a class="u-button-style u-nav-link"
                                                            href="/blog?category={{ $category->slug }}">{{ $category->name }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="u-nav-item">
                                        <a class="u-button-style u-nav-link" href="/blog">
                                            All Blogs
                                        </a>
                                    </li>
                                    @if (auth()->user())
                                        <li class="u-nav-item">
                                            <a class="u-button-style u-nav-link" href="/admin">
                                                Admin
                                            </a>
                                        </li>
                                    @endif
                                    <li class="u-nav-item">
                                        @if (auth()->user())
                                            <form action="/logout" method="post">
                                                @csrf
                                                <button type="input"
                                                    class="u-button-style u-nav-link">Logout</button>
                                            </form>
                                        @else
                                            <a class="u-button-style u-nav-link" href="/login">
                                                Login
                                            </a>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="u-black u-menu-overlay u-opacity u-opacity-70"></div>
                    </div>
                    <style class="menu-style">
                        @media (max-width: 939px) {
                            [data-responsive-from="MD"] .u-nav-container {
                                display: none;
                            }

                            [data-responsive-from="MD"] .menu-collapse {
                                display: block;
                            }
                        }
                    </style>
                </nav>
            </div>
        </div>
    </div>
</header>
