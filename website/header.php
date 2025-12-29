
    
     <style>
        
        .zx9k_header_main_wrapper {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            position: relative;
        }

        .qw7m_header_content_container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .rt5n_brand_logo_element {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            text-decoration: none;
        }

        .yh3p_mobile_toggle_button {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 0.5rem;
            background: none;
            border: none;
        }

        .bg8k_hamburger_line_span {
            width: 25px;
            height: 3px;
            background-color: #333;
            margin: 3px 0;
            transition: 0.3s;
        }

        .ui4l_navigation_menu_list {
            display: flex;
            list-style: none;
            gap: 2rem;
            margin: 0;
        }

        .kj6v_nav_menu_item {
            position: relative;
        }

        .mn2c_nav_link_anchor {
            text-decoration: none;
            color: #555;
            font-weight: 600;
            padding: 0.5rem 0;
            font-size:1.2rem;
            transition: color 0.3s ease;
            display: block;
        }

        .mn2c_nav_link_anchor:hover {
            color: #6D0107;
        }

        .df9x_dropdown_submenu_list {
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            min-width: 180px;
            list-style: none;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
            border-radius: 4px;
            padding: 0.5rem 0;
        }

        .kj6v_nav_menu_item:hover .df9x_dropdown_submenu_list {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .er7j_dropdown_item {
            padding: 0;
        }

        .pk5w_dropdown_link {
            display: block;
            padding: 0.75rem 1rem;
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }

        .pk5w_dropdown_link:hover {
            background-color: #f8f9fa;
            color: #6D0107;
        }

        /* Mobile menu styles */
        @media (max-width: 768px) {
            .yh3p_mobile_toggle_button {
                display: flex;
            }

            .ui4l_navigation_menu_list {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: #ffffff;
                flex-direction: column;
                gap: 0;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
                z-index: 999;
            }

            .ui4l_navigation_menu_list.active {
                max-height: 400px;
                padding: 1rem 0;
            }

            .kj6v_nav_menu_item {
                border-bottom: 1px solid #f0f0f0;
            }

            .mn2c_nav_link_anchor {
                padding: 1rem 2rem;
                border-bottom: none;
            }

            .df9x_dropdown_submenu_list {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                background-color: #f8f9fa;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            .kj6v_nav_menu_item.submenu-open .df9x_dropdown_submenu_list {
                max-height: 200px;
            }

            .pk5w_dropdown_link {
                padding: 0.75rem 3rem;
                font-size: 0.85rem;
            }

            /* Hamburger animation */
            .yh3p_mobile_toggle_button.active .bg8k_hamburger_line_span:nth-child(1) {
                transform: rotate(-45deg) translate(-5px, 6px);
            }

            .yh3p_mobile_toggle_button.active .bg8k_hamburger_line_span:nth-child(2) {
                opacity: 0;
            }

            .yh3p_mobile_toggle_button.active .bg8k_hamburger_line_span:nth-child(3) {
                transform: rotate(45deg) translate(-5px, -6px);
            }
        }

        /* Tablet responsive */
        @media (max-width: 1024px) and (min-width: 769px) {
            .ui4l_navigation_menu_list {
                gap: 1.5rem;
            }
            
            .zx9k_header_main_wrapper {
                padding: 1rem 1.5rem;
            }
        }

        /* Demo content */
        .vh8n_demo_content_section {
            padding: 3rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
            color: #666;
        }
    </style>
    
    <header class="zx9k_header_main_wrapper">
        <div class="qw7m_header_content_container">
      
                                        <a rel="home" href="index.php">
                                    <img src="assets/TruHealers (1).png" width="170px" height="60px"  alt="Home" class="img-fluid" /> </a>
            
            <button class="yh3p_mobile_toggle_button" onclick="toggleMobileMenu()">
                <span class="bg8k_hamburger_line_span"></span>
                <span class="bg8k_hamburger_line_span"></span>
                <span class="bg8k_hamburger_line_span"></span>
            </button>
            
            <nav>
                <ul class="ui4l_navigation_menu_list" id="mobileMenuList">
                    <li class="kj6v_nav_menu_item">
                        <a href="index.php" class="mn2c_nav_link_anchor">Home</a>
                    </li>
                    
                    <li class="kj6v_nav_menu_item">
                        <a href="#services" class="mn2c_nav_link_anchor">Services</a>
                        <ul class="df9x_dropdown_submenu_list">
                            <li class="er7j_dropdown_item"><a href="urology.php" class="pk5w_dropdown_link">Urology</a></li>
                            <li class="er7j_dropdown_item"><a href="cancer-care.php" class="pk5w_dropdown_link">Cancer Care</a></li>
                            <li class="er7j_dropdown_item"><a href="bladder-tumors.php" class="pk5w_dropdown_link">Bladder Tumours</a></li>
                            <li class="er7j_dropdown_item"><a href="cervical-cancer.php" class="pk5w_dropdown_link">Cervical Cancers Diagnosis</a></li>
                            <li class="er7j_dropdown_item"><a href="cancer-care.php" class="pk5w_dropdown_link">Cancer Surgery</a></li>
                            <li class="er7j_dropdown_item"><a href="liver-transplant.php" class="pk5w_dropdown_link">Liver Transplant</a></li>
                            <li class="er7j_dropdown_item"><a href="lymphoma.php" class="pk5w_dropdown_link">Advance Lymphoma</a></li>
                        </ul>
                    </li>
                   
                    <li class="kj6v_nav_menu_item">
                        <a href="#form" class="mn2c_nav_link_anchor">Contact</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>


     <script>
        function toggleMobileMenu() {
            const mobileButton = document.querySelector('.yh3p_mobile_toggle_button');
            const mobileMenu = document.getElementById('mobileMenuList');
            
            mobileButton.classList.toggle('active');
            mobileMenu.classList.toggle('active');
        }

        // Handle submenu toggles on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.kj6v_nav_menu_item');
            
            navItems.forEach(item => {
                const link = item.querySelector('.mn2c_nav_link_anchor');
                const submenu = item.querySelector('.df9x_dropdown_submenu_list');
                
                if (submenu) {
                    link.addEventListener('click', function(e) {
                        if (window.innerWidth <= 768) {
                            e.preventDefault();
                            item.classList.toggle('submenu-open');
                        }
                    });
                }
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const header = document.querySelector('.zx9k_header_main_wrapper');
            const mobileButton = document.querySelector('.yh3p_mobile_toggle_button');
            const mobileMenu = document.getElementById('mobileMenuList');
            
            if (!header.contains(e.target)) {
                mobileButton.classList.remove('active');
                mobileMenu.classList.remove('active');
            }
        });
    </script>