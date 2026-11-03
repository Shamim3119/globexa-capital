<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Globexa Capital Ltd</title>
    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->
    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Law Firm Application" />
    <meta name="author" content="ColorlibHQ" />
    
    <meta
      name="description"
      content="Law Firm Application is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance."
    />

    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="/dist/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="/dist/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


  </head>

  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">



    <button
        type="button"
        id="globexa-enable-sound"
        class="btn btn-warning btn-sm"
        style="
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 99999;
        "
    >
        🔔 Enable Chat Sound
    </button>


    <button
        type="button"
        id="globexa-test-notification"
        class="btn btn-primary btn-sm"
        style="
            position: fixed;
            bottom: 60px;
            right: 20px;
            z-index: 99999;
        "
    >
        🔔 Test Desktop Notification
    </button>
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <!--
            <li class="nav-item d-none d-md-block">
              <a href="#" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="#" class="nav-link">Contact</a>
            </li>
            -->
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Navbar Search-->
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <!--end::Navbar Search-->

            <!--begin::Messages Dropdown Menu-->
            <li class="nav-item dropdown">
              <a class="nav-link" data-bs-toggle="dropdown" href="#">
                <i class="bi bi-chat-text"></i>
                <span class="navbar-badge badge text-bg-danger">3</span>
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <a href="#" class="dropdown-item">
                  <!--begin::Message-->
                  <div class="d-flex">
                    <div class="flex-shrink-0">
                      <img
                        src="/dist/assets/img/user1-128x128.jpg"
                        alt="User Avatar"
                        class="img-size-50 rounded-circle me-3"
                      />
                    </div>
                    <div class="flex-grow-1">
                      <h3 class="dropdown-item-title">
                        Brad Diesel
                        <span class="float-end fs-7 text-danger"
                          ><i class="bi bi-star-fill"></i
                        ></span>
                      </h3>
                      <p class="fs-7">Call me whenever you can...</p>
                      <p class="fs-7 text-secondary">
                        <i class="bi bi-clock-fill me-1"></i> 4 Hours Ago
                      </p>
                    </div>
                  </div>
                  <!--end::Message-->
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                  <!--begin::Message-->
                  <div class="d-flex">
                    <div class="flex-shrink-0">
                      <img
                        src="/dist/assets/img/user8-128x128.jpg"
                        alt="User Avatar"
                        class="img-size-50 rounded-circle me-3"
                      />
                    </div>
                    <div class="flex-grow-1">
                      <h3 class="dropdown-item-title">
                        John Pierce
                        <span class="float-end fs-7 text-secondary">
                          <i class="bi bi-star-fill"></i>
                        </span>
                      </h3>
                      <p class="fs-7">I got your message bro</p>
                      <p class="fs-7 text-secondary">
                        <i class="bi bi-clock-fill me-1"></i> 4 Hours Ago
                      </p>
                    </div>
                  </div>
                  <!--end::Message-->
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                  <!--begin::Message-->
                  <div class="d-flex">
                    <div class="flex-shrink-0">
                      <img
                        src="/dist/assets/img/user3-128x128.jpg"
                        alt="User Avatar"
                        class="img-size-50 rounded-circle me-3"
                      />
                    </div>
                    <div class="flex-grow-1">
                      <h3 class="dropdown-item-title">
                        Nora Silvester
                        <span class="float-end fs-7 text-warning">
                          <i class="bi bi-star-fill"></i>
                        </span>
                      </h3>
                      <p class="fs-7">The subject goes here</p>
                      <p class="fs-7 text-secondary">
                        <i class="bi bi-clock-fill me-1"></i> 4 Hours Ago
                      </p>
                    </div>
                  </div>
                  <!--end::Message-->
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
              </div>
            </li>
            <!--end::Messages Dropdown Menu-->

            <!--begin::Notifications Dropdown Menu-->
            <li class="nav-item dropdown">
              <a class="nav-link" data-bs-toggle="dropdown" href="#">
                <i class="bi bi-bell-fill"></i>
                <span class="navbar-badge badge text-bg-warning">15</span>
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <span class="dropdown-item dropdown-header">15 Notifications</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                  <i class="bi bi-envelope me-2"></i> 4 new messages
                  <span class="float-end text-secondary fs-7">3 mins</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                  <i class="bi bi-people-fill me-2"></i> 8 friend requests
                  <span class="float-end text-secondary fs-7">12 hours</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                  <i class="bi bi-file-earmark-fill me-2"></i> 3 new reports
                  <span class="float-end text-secondary fs-7">2 days</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer"> See All Notifications </a>
              </div>
            </li>
            <!--end::Notifications Dropdown Menu-->

            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="{{ session('user_image') ? asset('storage/' . session('user_image')) : 'https://via.placeholder.com/50' }}"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                />
                <span class="d-none d-md-inline">{{ session('user_name') }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="{{ session('user_image') ? asset('storage/' . session('user_image')) : 'https://via.placeholder.com/50' }}"
                    class="rounded-circle shadow"
                    alt="User Image"
                  />
                  <p>
                    {{ session('user_name') }}
                    <small>Member since Nov. 2023</small>
                  </p>
                </li>
                <!--end::User Image-->
                <!--begin::Menu Body-->
                <li class="user-body">
                  <!--begin::Row-->
                  <div class="row">
                    <div class="col-4 text-center">
                      <a href="#">Followers</a>
                    </div>
                    <div class="col-4 text-center">
                      <a href="#">Sales</a>
                    </div>
                    <div class="col-4 text-center">
                      <a href="#">Friends</a>
                    </div>
                  </div>
                  <!--end::Row-->
                </li>
                <!--end::Menu Body-->
                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="{{ route('profile.index', ['tab' => 'Profile', 'flag' => 'true']) }}" class="btn btn-outline-secondary">Profile</a>
                  <a onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-outline-danger float-end">Sign out</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="/dist/index.html" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="{{ session('business_logo') ? asset('storage/' . session('business_logo')) : 'https://via.placeholder.com/50' }}"
              alt="Globexa Capital Ltd Logo"
              class="brand-image opacity-75 shadow"
            />
 
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">{{ session('business_name')}}</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        @include('layouts.menu')
        <!--end::Sidebar Wrapper-->
 
      </aside>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">{{ $title ?? 'Dashboard' }}</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item">{{ $title ?? 'Home' }}</li>
                  <li class="breadcrumb-item active" aria-current="page">{{ $sub_title ?? 'Dashboard' }}</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
                {{ $slot }}
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2014-2026&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="/dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!-- OPTIONAL SCRIPTS -->

    <!-- apexcharts -->
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>

<script src="{{ asset('js/script.js') }}"></script>

<script>
(function () {
    if (window.globexaChatNotificationInitialized) return;

    window.globexaChatNotificationInitialized = true;

    const messageStorageKey = 'globexa-chat-last-notified-id';
    const soundStorageKey = 'globexa-chat-sound-enabled';

    const soundButton = document.getElementById('globexa-enable-sound');

    let audioContext = null;
    let audioEnabled = false;

    // Preserve previous sound preference.
    let soundPreference =
        localStorage.getItem(soundStorageKey) === 'true';

    function updateSoundButton() {
        if (!soundButton) return;

        soundButton.classList.remove(
            'btn-warning',
            'btn-success',
            'btn-secondary'
        );

        if (!soundPreference) {
            soundButton.textContent = '🔕 Chat Sound OFF';
            soundButton.classList.add('btn-secondary');
            return;
        }

        if (audioEnabled && audioContext?.state === 'running') {
            soundButton.textContent = '🔔 Chat Sound ON';
            soundButton.classList.add('btn-success');
        } else {
            soundButton.textContent = '🔔 Click to Activate Sound';
            soundButton.classList.add('btn-warning');
        }
    }

    function getLatestMessageId() {
        const element = document.getElementById(
            'globexa-chat-notification'
        );

        return Number(element?.dataset.latestMessageId || 0);
    }

    async function enableAudio(playConfirmation = false) {
        if (!soundPreference) return;

        try {
            const AudioContextClass =
                window.AudioContext ||
                window.webkitAudioContext;

            if (!AudioContextClass) {
                console.warn('Web Audio API is not supported');
                return;
            }

            if (!audioContext) {
                audioContext = new AudioContextClass();
            }

            await audioContext.resume();

            audioEnabled = audioContext.state === 'running';

            updateSoundButton();

            console.log(
                'Globexa Chat Audio:',
                audioContext.state
            );

            if (audioEnabled && playConfirmation) {
                playSound();
            }

        } catch (error) {
            console.error('Globexa Audio Error:', error);
        }
    }

    function playSound() {
        if (!soundPreference) return;

        if (!audioEnabled || !audioContext) return;

        if (audioContext.state !== 'running') {
            console.warn('Chat Audio is not running');
            return;
        }

        try {
            const now = audioContext.currentTime;

            const oscillator = audioContext.createOscillator();
            const gain = audioContext.createGain();

            oscillator.type = 'sine';

            oscillator.frequency.setValueAtTime(880, now);

            gain.gain.setValueAtTime(0.15, now);

            gain.gain.exponentialRampToValueAtTime(
                0.001,
                now + 0.35
            );

            oscillator.connect(gain);
            gain.connect(audioContext.destination);

            oscillator.start(now);
            oscillator.stop(now + 0.35);

            console.log('Globexa Chat Notification Sound Played');

        } catch (error) {
            console.error('Chat Sound Error:', error);
        }
    }

    async function toggleSound(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        // Case 1:
        // Preference ON, but audio not activated on this page.
        // Yellow button -> Green button.
        // Do NOT turn sound OFF.
        if (
            soundPreference &&
            (!audioEnabled || audioContext?.state !== 'running')
        ) {
            await enableAudio(true);
            return;
        }

        // Case 2:
        // Sound is currently ON.
        // Green button -> Gray button.
        if (soundPreference) {
            soundPreference = false;

            localStorage.setItem(soundStorageKey, 'false');

            audioEnabled = false;

            if (audioContext && audioContext.state === 'running') {
                await audioContext.suspend();
            }

            updateSoundButton();

            console.log('Globexa Chat Sound: OFF');
            return;
        }

        // Case 3:
        // Sound is currently OFF.
        // Gray button -> Green button.
        soundPreference = true;

        localStorage.setItem(soundStorageKey, 'true');

        await enableAudio(true);

        console.log('Globexa Chat Sound: ON');
    }

    function checkMessages() {
        const element = document.getElementById(
            'globexa-chat-notification'
        );

        if (!element) return;

        const latestId = Number(
            element.dataset.latestMessageId || 0
        );

        if (!latestId) return;

        const storedId = Number(
            localStorage.getItem(messageStorageKey) || 0
        );

        if (!storedId) {
            localStorage.setItem(
                messageStorageKey,
                String(latestId)
            );
            return;
        }

        if (latestId > storedId) {
            localStorage.setItem(
                messageStorageKey,
                String(latestId)
            );

            console.log('Globexa New Chat Message:', latestId);

            // Existing notification sound
            playSound();

            // New desktop notification event
            window.dispatchEvent(
                new CustomEvent('globexa:new-client-message', {
                    detail: {
                        messageId: latestId,
                        clientName:
                            element.dataset.clientName || 'Client',
                        message:
                            element.dataset.messagePreview || 'New message',
                        conversationId: Number(
                            element.dataset.conversationId || 0
                        )
                    }
                })
            );
        }
    }

    // Sound ON/OFF button.
    if (soundButton) {
        soundButton.addEventListener('click', toggleSound);
    }

    // Automatically unlock audio after the first user interaction
    // when the saved preference is ON.
    function unlockAudio(event) {
        if (!soundPreference) return;

        // The sound button has its own handler.
        if (event.target.closest('#globexa-enable-sound')) {
            return;
        }

        if (audioEnabled && audioContext?.state === 'running') {
            return;
        }

        enableAudio(false);
    }

    // Unlock on normal page interaction.
    document.addEventListener('pointerdown', unlockAudio, {
        capture: true
    });

    document.addEventListener('keydown', unlockAudio, {
        capture: true
    });
    // Detect new messages.
    setInterval(checkMessages, 1000);

    updateSoundButton();
    checkMessages();

    console.log('Globexa Chat Notification System Initialized');
})();
</script>


<!-- Alpine -->
 <!--
<script src="//unpkg.com/alpinejs" defer></script>
-->
    <script>







      // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
      // IT'S ALL JUST JUNK FOR DEMO
      // ++++++++++++++++++++++++++++++++++++++++++

      const visitors_chart_options = {
        series: [
          {
            name: 'High - 2023',
            data: [100, 120, 170, 167, 180, 177, 160],
          },
          {
            name: 'Low - 2023',
            data: [60, 80, 70, 67, 80, 77, 100],
          },
        ],
        chart: {
          height: 200,
          type: 'line',
          toolbar: {
            show: false,
          },
        },
        colors: ['#0d6efd', '#adb5bd'],
        stroke: {
          curve: 'smooth',
        },
        grid: {
          borderColor: '#e7e7e7',
          row: {
            colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.5,
          },
        },
        legend: {
          show: false,
        },
        markers: {
          size: 1,
        },
        xaxis: {
          categories: ['22th', '23th', '24th', '25th', '26th', '27th', '28th'],
        },
      };

      const visitorsChartElement = document.querySelector('#visitors-chart');

      if (visitorsChartElement && typeof ApexCharts !== 'undefined') {
          const visitors_chart = new ApexCharts(
              visitorsChartElement,
              visitors_chart_options
          );

          visitors_chart.render();
      }

      const sales_chart_options = {
        series: [
          {
            name: 'Net Profit',
            data: [44, 55, 57, 56, 61, 58, 63, 60, 66],
          },
          {
            name: 'Revenue',
            data: [76, 85, 101, 98, 87, 105, 91, 114, 94],
          },
          {
            name: 'Free Cash Flow',
            data: [35, 41, 36, 26, 45, 48, 52, 53, 41],
          },
        ],
        chart: {
          type: 'bar',
          height: 200,
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded',
          },
        },
        legend: {
          show: false,
        },
        colors: ['#0d6efd', '#20c997', '#ffc107'],
        dataLabels: {
          enabled: false,
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['transparent'],
        },
        xaxis: {
          categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
        },
        fill: {
          opacity: 1,
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return '$ ' + val + ' thousands';
            },
          },
        },
      };

      const salesChartElement = document.querySelector('#sales-chart');

      if (salesChartElement && typeof ApexCharts !== 'undefined') {
          const sales_chart = new ApexCharts(
              salesChartElement,
              sales_chart_options
          );

          sales_chart.render();
      }
    </script>


    <!--end::Script-->

    <!-- Desktop Notification: load after the button exists -->
  <script>
  (function () {

      if (window.globexaDesktopNotificationInitialized) return;

      window.globexaDesktopNotificationInitialized = true;

      const testButton = document.getElementById(
          'globexa-test-notification'
      );

      if (!('Notification' in window)) {
          console.warn('Desktop Notifications not supported');
          return;
      }

      console.log(
          'Globexa Notification Permission:',
          Notification.permission
      );

      function showTestNotification() {

          try {

              const notification = new Notification(
                  'Globexa Capital Live Chat',
                  {
                      body: 'Test notification from Globexa Capital Admin Panel',
                      icon: '/favicon.ico',
                      tag: 'globexa-test-notification'
                  }
              );

              notification.onclick = function () {
                  window.focus();
                  notification.close();
              };

              console.log('Globexa Test Notification Created');

          } catch (error) {
              console.error('Notification Error:', error);
          }
      }

      if (testButton) {

          testButton.addEventListener('click', function () {

              console.log('Notification Button Clicked');

              const permission = Notification.permission;

              if (permission === 'granted') {
                  showTestNotification();
                  return;
              }

              if (permission === 'denied') {
                  alert(
                      'Notification permission is blocked. Please enable it from Firefox Site Permissions.'
                  );
                  return;
              }

              // Request permission directly inside user click event.
              Notification.requestPermission().then(function (result) {

                  console.log(
                      'Notification Permission Result:',
                      result
                  );

                  if (result === 'granted') {
                      showTestNotification();
                  } else {
                      console.warn('Notification Permission Not Granted');
                  }

              });

          });
      }


      // Automatic desktop notification for new client messages
      window.addEventListener(
          'globexa:new-client-message',
          function (event) {

              if (Notification.permission !== 'granted') {
                  return;
              }

              const data = event.detail;

              try {
                  const notification = new Notification(
                      'New Message - ' + data.clientName,
                      {
                          body: data.message,
                          icon: '/favicon.ico',
                          tag: 'globexa-client-message-' + data.messageId
                      }
                  );

                  notification.onclick = function () {
                      window.focus();

                      if (data.conversationId > 0) {
                          window.location.href =
                              '/chat?conversation=' +
                              encodeURIComponent(data.conversationId);
                      } else {
                          window.location.href = '/chat';
                      }

                      notification.close();
                  };

                  console.log(
                      'Globexa Desktop Notification Created:',
                      data.messageId
                  );

              } catch (error) {
                  console.error(
                      'Globexa Desktop Notification Error:',
                      error
                  );
              }
          }
      );

      console.log('Globexa Desktop Notification System Initialized');

  })();
  </script>



  <script>
    (function () {
        'use strict';

        if (window.globexaAdminHeartbeatInitialized) return;
        window.globexaAdminHeartbeatInitialized = true;

        const heartbeatUrl = @json(route('admin.chat.heartbeat'));
        const csrfToken = @json(csrf_token());

        const HEARTBEAT_INTERVAL = 30000; // 30 seconds

        let heartbeatInProgress = false;

        async function sendHeartbeat() {
            if (heartbeatInProgress) return;

            // Do not report activity while the browser tab is hidden.
           // if (document.visibilityState !== 'visible') return;

            heartbeatInProgress = true;

            try {
                const response = await fetch(heartbeatUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    console.warn(
                        'Globexa Admin Heartbeat Failed:',
                        response.status
                    );
                    return;
                }

                console.log('Globexa Admin Heartbeat: OK');

            } catch (error) {
                console.error(
                    'Globexa Admin Heartbeat Error:',
                    error
                );
            } finally {
                heartbeatInProgress = false;
            }
        }

        // Send immediately when the admin page opens.
        sendHeartbeat();

        // Repeat every 30 seconds.
        setInterval(sendHeartbeat, HEARTBEAT_INTERVAL);

        // Send when admin returns to the browser tab.
        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') {
                sendHeartbeat();
            }
        });

        console.log('Globexa Admin Heartbeat System Initialized');
    })();
  </script>
  </body>
  <!--end::Body-->
</html>