<!-- Core -->
<script src="{{ asset('public/vendor/js-cookie/js.cookie.js') }}"></script>

<script type="text/javascript">
    var company_currency_code = '{{ setting('default.currency') }}';
</script>

@stack('scripts_start') @apexchartsScripts @stack('charts')

<!-- <script type="text/javascript" src="{{ asset('public/akaunting-js/hotkeys.js') }}" defer></script> -->
<script
    type="text/javascript"
    src="{{ asset('public/akaunting-js/generalAction.js') }}"
></script>
<script
    type="text/javascript"
    src="{{ asset('public/akaunting-js/popper.js') }}"
></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>


<!-- Matomo -->

<script>
  var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="//matomo.silky.systems/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '4']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<!-- End Matomo Code -->

<script type="text/javascript">

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.user-menu').forEach(menu => {
        menu.classList.add("ltr:-right-80", "rtl:-left-80");
        menu.classList.remove("ltr:right-0", "rtl:left-0");

    });
});

window.addEventListener('load', function() {
    document.querySelectorAll('.user-menu').forEach(menu => {
        if(!menu.classList.contains("ltr:-right-80") || !menu.classList.contains("rtl:-left-80")) {
            menu.classList.add("ltr:-right-80", "rtl:-left-80");
     }
});
});
    "use strict";

    var Layout = (function () {
        const toggleButton = document.querySelector(".toggle-button");
        const sideBar = document.querySelector(".js-main-menu");
        const navbarMenu = document.querySelector(".js-menu");
        const mainContent = document.querySelector(".main-menu");
        const menus = document.querySelectorAll(".user-menu");
        const menuButtons = document.querySelectorAll(".menu-button");
        const detailsEL = mainContent.getElementsByTagName("details");
        const sectionContent = document.querySelector(".main-content");
        const menuBackground = document.querySelector(".js-menu-background");

        //animation for notification icon
        if (document.querySelector('[data-menu="notifications-menu"]')) {
            setTimeout(function () {
                document
                    .querySelector('[data-menu="notifications-menu"]')
                    .classList.remove("animate-vibrate");
            }, 6000);
        }

      // Parent parent open when child is active
Array.from(detailsEL).forEach((el) => {
    el.addEventListener("toggle", function (e) {
        // Only auto-close other menus if this isn't a child of an already open menu
        if (el.open && !el.closest('details[open]')) {
            detailsEL.forEach((panel) => {
                if (panel !== el && !panel.contains(el)) {
                    panel.removeAttribute("open");
                }
            });
            el.scrollIntoView({ behavior: "smooth" });
        }
    });
});

// keep parent menus open
function setActiveMenu() {
    const currentPath = window.location.pathname;
    const menuLinks = document.querySelectorAll('.main-menu a[href]');

    menuLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            // Find parent details elements and open them
            let parentDetails = link.closest('details');
            while (parentDetails) {
                parentDetails.open = true;
                parentDetails = parentDetails.parentElement.closest('details');
            }
        }
    });
}

// Call it when page loads
document.addEventListener('DOMContentLoaded', setActiveMenu);
window.addEventListener('load', setActiveMenu);
        // Collapse to icons-only
        function contentTransitionLeft() {
            const sidebar = document.querySelector(".js-main-menu");
            sidebar.classList.add("sidebar-collapsed");
            document
                .querySelector(".main-content")
                .classList.add("xl:ltr:ml-16", "xl:rtl:mr-16");
            document
                .querySelector(".main-content")
                .classList.remove("xl:ltr:ml-56", "xl:rtl:mr-56");

            // Rotate to point left
            toggleButton
                .querySelector("span")
                .classList.remove("ltr:rotate-90", "rtl:-rotate-90");
            toggleButton
                .querySelector("span")
                .classList.add("ltr:-rotate-90", "rtl:rotate-90");
        }

        function contentTransitionRight() {
            const sidebar = document.querySelector(".js-main-menu");
            sidebar.classList.remove("sidebar-collapsed");
            document
                .querySelector(".main-content")
                .classList.remove("xl:ltr:ml-16", "xl:rtl:mr-16");
            document
                .querySelector(".main-content")
                .classList.add("xl:ltr:ml-56", "xl:rtl:mr-56");

            // Rotate to point right
            toggleButton
                .querySelector("span")
                .classList.remove("ltr:-rotate-90", "rtl:rotate-90");
            toggleButton
                .querySelector("span")
                .classList.add("ltr:rotate-90", "rtl:-rotate-90");
        }
        function hiddenSidebar() {
            sideBar.classList.add("menu-list-hidden");

            toggleButton.classList.add("ltr:left-12", "rtl:right-12");
        }

        function unHiddenSidebar() {
            toggleButton.classList.remove("ltr:left-12", "rtl:right-12");

            sideBar.classList.remove("menu-list-hidden");
        }

        //if there are notifications, remove count badge
        function notificationCount(action) {
            let notification_count = document.querySelector(
                "[data-notification-count]"
            );

            if (notification_count) {
                notification_count.style = `display: ${action}`;
            }
        }

        //slide menu actions together responsive version
        function slideMenu() {
            if (document.body.clientWidth < 1280) {
                mobileMenuHidden();
            } else {
                const sidebar = document.querySelector(".js-main-menu");
                if (sidebar.classList.contains("sidebar-collapsed")) {
                    contentTransitionRight();
                } else {
                    contentTransitionLeft();
                }
            }
        }
        let isHoverEnabled = false;
        let isSidebarCollapsed = false;

        toggleButton.addEventListener("click", function () {
            if (!isSidebarCollapsed) {
                // Sidebar is expanded, collapse it and enable hover
                contentTransitionLeft();
                isSidebarCollapsed = true;
                isHoverEnabled = true;
            } else {
                // Sidebar is collapsed, expand fully and disable hover
                contentTransitionRight();
                isSidebarCollapsed = false;
                isHoverEnabled = false;
            }
        });

        function expandSidebarTemp() {
            if (isSidebarCollapsed && isHoverEnabled) {
                contentTransitionRight();
            }
        }

        function collapseSidebarTemp() {
            if (isSidebarCollapsed && isHoverEnabled) {
                contentTransitionLeft();
            }
        }

        sideBar.addEventListener("mouseenter", expandSidebarTemp);
        sideBar.addEventListener("mouseleave", collapseSidebarTemp);

        toggleButton.addEventListener("mouseenter", expandSidebarTemp);
        toggleButton.addEventListener("mouseleave", collapseSidebarTemp);

        //general left menu actions (show settings menu etc..)

        function toggleMenu(iconButton, event) {
    event.preventDefault();
    const isRTL = document.documentElement.dir === 'rtl';
    const menuRef = iconButton.getAttribute("data-menu");
    const menu = document.querySelector(`.${menuRef}`);

    // Get the icon element
    const iconElement = iconButton.querySelector('[name]') || iconButton.children[0];

    // If menu is open, close it
    if (iconElement.textContent === "cancel") {
        iconElement.textContent = iconElement.getAttribute('name');
        iconElement.classList.remove("active");
        menu.classList.remove(isRTL ? "rtl:left-0" : "ltr:right-0");
        menu.classList.add(isRTL ? "rtl:-left-80" : "ltr:-right-80");
        return;
    }

    // Close all other menus first
    document.querySelectorAll('.user-menu').forEach(m => {
        m.classList.remove("ltr:right-0", "rtl:left-0");
        m.classList.add("ltr:-right-80", "rtl:-left-80");
    });

    document.querySelectorAll('.menu-button').forEach(btn => {
        const btnIcon = btn.querySelector('[name]') || btn.children[0];
        if (btnIcon && btn !== iconButton) {
            btnIcon.textContent = btnIcon.getAttribute('name');
            btnIcon.classList.remove("active");
        }
    });

    // Open current menu
    iconElement.textContent = 'cancel';
    iconElement.classList.add("active");
    menu.classList.remove(isRTL ? "rtl:-left-80" : "ltr:-right-80");
    menu.classList.add(isRTL ? "rtl:left-0" : "ltr:right-0");
}

        const menuCloseButtons = document.querySelectorAll("[data-menu-close]");

        // Update the menuCloseButtons click handler to this:
        menuCloseButtons.forEach((btn) => {
    btn.addEventListener("click", function() {
        // Close all menus
        menus.forEach((menu) => {
            menu.classList.remove("ltr:right-0", "rtl:left-0");
            menu.classList.add("ltr:-right-80", "rtl:-left-80");
        });

        menuButtons.forEach((iconButton) => {
            const icon = iconButton.querySelector('[name]') ||
                        iconButton.querySelector('#profile-menu-icon') ||
                        iconButton.children[0];
            if (icon) {
                icon.textContent = icon.getAttribute('name');
                icon.classList.remove("active");
            }
        });

        // Show main content if needed
        mainContent.classList.remove("hidden");
        sideBar.classList.remove("hidden");

        // Hide menu background overlay
        menuBackground.classList.remove("visible");
        menuBackground.classList.add("invisible");
    });
});

        if (document.body.clientWidth >= 1280) {

            if (is_profile_menu == 1) {
    let profile_menu_html = document.querySelector(".profile-menu");
    let profile_icon_html = document.querySelector("[data-menu='profile-menu']");

    const iconElement = profile_icon_html.querySelector('span.material-icons-outlined[name="account_circle"]') ||
                        profile_icon_html.children[0];

    if (iconElement) {
        iconElement.classList.remove("hidden");
    }

}


}
        //if mobile menu, menu is active
        function mobileMenuActive() {
            navbarMenu.classList.add("ltr:left-0", "rtl:right-0");
            navbarMenu.classList.remove("ltr:-left-80", "rtl:-right-80");

            menuBackground.classList.add("visible");
            menuBackground.classList.remove("invisible");
        }

        //if mobile menu, menu is hidden
        function mobileMenuHidden() {
            navbarMenu.classList.remove("ltr:left-0", "rtl:right-0");
    navbarMenu.classList.add("ltr:-left-80", "rtl:-right-80");
    mainContent.classList.remove("hidden");

            menus.forEach((menu) => {
        menu.classList.remove("ltr:right-0", "rtl:left-0");
        menu.classList.add("ltr:-right-80", "rtl:-left-80");
    });

            menuButtons.forEach((iconButton) => {
                iconButton.children[0].classList.remove("active");
                iconButton.children[0].textContent =
                    iconButton.children[0].getAttribute("name");
            });

            menuBackground.classList.remove("visible");
            menuBackground.classList.add("invisible");
        }

        document
            .querySelector(".js-hamburger-menu")
            .addEventListener("click", function () {
                mobileMenuActive();
            });

        menuBackground.addEventListener("click", function () {
            mobileMenuHidden();
        });

        menuButtons.forEach((iconButton) =>
            iconButton.addEventListener("click", function (e) {
                toggleMenu(iconButton, e);
            })
        );
    })(500);


    //language change

        async function changeLanguage(locale) {
    try {
        const buttons = document.querySelectorAll('[onclick^="changeLanguage("]');
        buttons.forEach(btn => {
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        });

        // NProgress will auto-start from interceptor
        const response = await axios.post('{{ route('language.update') }}', {
            locale: locale
        }, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            withCredentials: true
        });

        if (response.data.success) {
            window.location.reload();
        }
    } catch (error) {
        document.querySelectorAll('[onclick^="changeLanguage("]').forEach(btn => {
            btn.disabled = false;
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
        });
    }
}
    //language change end


</script>

@stack('body_css') @stack('body_stylesheet') @stack('body_js')
@stack('body_scripts') @livewireScripts

<script src="{{ asset('public/vendor/alpinejs/alpine.min.js') }}"></script>

<!-- Livewire -->
<script type="text/javascript">
    window.livewire_app_url = {{ company_id() }};
</script>

@stack('scripts_end')
