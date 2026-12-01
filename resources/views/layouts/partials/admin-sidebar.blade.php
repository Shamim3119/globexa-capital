<div class="sidebar-wrapper">

        <nav class="mt-2">
              <!--begin::Sidebar Menu-->
              <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="navigation"
                aria-label="Main navigation"
                data-accordion="false"
                id="navigation"
              >

             <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                </a>
              </li>

              {{-- Support Chat --}}
              <li class="nav-item">
                  <a
                      href="{{ route('chat.index') }}"
                      class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}"
                  >
                      <i class="nav-icon bi bi-chat-dots-fill"></i>

                      <p>
                          Support Chat

                          <livewire:chat.unread-badge />
                      </p>
                  </a>
              </li>



              <li class="nav-item {{ request()->routeIs('parameter.*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-bricks"></i>
                  <p>
                    Parameters
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">

                  <li class="nav-item">
                      <a href="{{ route('parameter.index', ['tab' => 'currency']) }}" class="nav-link {{ request('tab') == 'currency' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Currency</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('parameter.index', ['tab' => 'banking-type']) }}" class="nav-link {{ request('tab') == 'banking-type' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Banking Type</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('parameter.index', ['tab' => 'transfer-type']) }}" class="nav-link {{ request('tab') == 'transfer-type' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Transfer Type</p>
                      </a>
                  </li>

                  

                  <li class="nav-item">
                    <a href="{{ route('bank-operator.index', ['tab' => 'bank-operator']) }}" class="nav-link {{ request('tab') == 'bank-operator' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Bank Operator</p>
                    </a>
                  </li>

                  <li class="nav-item">
                    <a href="{{ route('wallet-type.index', ['tab' => 'wallet-type']) }}" class="nav-link {{ request('tab') == 'wallet-type' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Wallet Type</p>
                    </a>
                  </li>

                  <li class="nav-item">
                    <a href="{{ route('wallet-transfer.index', ['tab' => 'wallet-transfer']) }}" class="nav-link {{ request('tab') == 'wallet-transfer' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Transfer Wallet</p>
                    </a>
                  </li>
                </ul>
              </li>

              <li class="nav-item">
                <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-universal-access"></i>
                  <p>Clients</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('rank-client-hero.index') }}" class="nav-link {{ request()->routeIs('rank-client-hero.*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-award"></i>
                  <p>Rank Client Hero</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('deposit.index') }}" class="nav-link {{ request()->routeIs('deposit*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-plus-circle"></i>
                    <p>Deposit</p>
                </a>
              </li>

              {{-- Investment Report --}}

              <li class="nav-item">

                  <a
                      href="{{ route('investment.index') }}"
                      class="nav-link {{ request()->routeIs('investment.index') ? 'active' : '' }}"
                  >
                      <i class="nav-icon bi bi-graph-up-arrow"></i>
                      <p>Investment</p>
                  </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('withdraw.index') }}" class="nav-link {{ request()->routeIs('withdraw*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-dash-circle"></i>
                  <p>Withdraw</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('refund.index') }}" class="nav-link {{ request()->routeIs('refund*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-arrow-counterclockwise"></i>
                    <p>Refund</p>
                </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('transfer.index') }}" class="nav-link {{ request()->routeIs('transfer*') ? 'active' : '' }}">
                      <i class="nav-icon bi bi-arrow-left-right"></i>
                      <p>Transfer</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('p2p.index') }}" class="nav-link {{ request()->routeIs('p2p*') ? 'active' : '' }}">
                      <i class="nav-icon bi bi-people-fill"></i>
                      <p>P2P</p>
                  </a>
              </li>


              <li class="nav-item {{ request()->routeIs('reference.*') || request()->routeIs('daily.*') || request()->routeIs('generation.*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-currency-dollar"></i>
                  <p>
                    Income
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>

                <ul class="nav nav-treeview">

                <li class="nav-item">
                    <a href="{{ route('reference.index', ['tab' => 'reference', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'reference' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Reference</p>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('daily.index', ['tab' => 'daily', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'daily' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Daily</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('generation.index', ['tab' => 'generation', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'generation' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>generation</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('salary.index', ['tab' => 'salary', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'salary' ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Salary</p>
                    </a>
                </li>

                    <li class="nav-item">
                      <a href="{{ route('ib.index', ['tab' => 'ib', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'ib' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>IB</p>
                      </a>
                  </li>

                </ul>
              </li>


                <li class="nav-item {{
                    request()->routeIs('change-password.*') ||
                    request()->routeIs('salary-slote.*') ||
                    request()->routeIs('salary-slot.*') ||
                    request()->routeIs('investment-charge.*') ||
                    request()->routeIs('deposite-commission.*') ||
                    request()->routeIs('rate.*') ||
                    request()->routeIs('bussiness.*') ||
                    request()->routeIs('profile.*') ||
                    request()->routeIs('generation-commission.*') ||
                    request()->routeIs('global-settings.*') ||
                    request()->routeIs('client-announcements.*') ||
                    request()->routeIs('client-banners.*')
                        ? 'menu-open'
                        : ''
                }}">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-boxes"></i>
                  <p>
                    Settings
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>

                <ul class="nav nav-treeview">

                  <li class="nav-item">
                      <a href="{{ route('rate.index', ['tab' => 'rate', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'rate' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Rate</p>
                      </a>
                  </li>


                @can('manage-client-passwords')

                  <li class="nav-item">

                      <a
                          href="{{ route('client-announcements.index') }}"
                          class="nav-link {{
                              request()->routeIs('client-announcements.*')
                                  ? 'active'
                                  : ''
                          }}"
                      >

                          <i class="nav-icon bi bi-megaphone"></i>

                          <p>
                              Client Announcements
                          </p>

                      </a>

                  </li>

                  @endcan

                  @can('manage-client-passwords')

                  <li class="nav-item">

                      <a
                          href="{{ route('client-banners.index') }}"
                          class="nav-link {{
                              request()->routeIs('client-banners.*')
                                  ? 'active'
                                  : ''
                          }}"
                      >

                          <i class="nav-icon bi bi-images"></i>

                          <p>
                              Client Banners
                          </p>

                      </a>

                  </li>

                  @endcan



                  <li class="nav-item">
                      <a href="{{ route('global-settings.index', ['tab' => 'global-settings', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'global-settings' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Global Settings</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('generation-commission.index', ['tab' => 'Generation Commission', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'generation-commission' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Generation Commission</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('deposite-commission.index', ['tab' => 'Investment Commission', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'investment-commission' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Investment Commission</p>
                      </a>
                  </li>


                  <li class="nav-item">
                      <a href="{{ route('investment-charge.index', ['tab' => 'Investment Charge', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'investment-charge' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Investment Charge</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('salary-slot.index', ['tab' => 'Salary Slot', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'salary-slot' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Salary Slot</p>
                      </a>
                  </li>
 

                  <li class="nav-item">
                      <a href="{{ route('bussiness.index', ['tab' => 'Bussiness', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'bussiness' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Bussiness</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('profile.index', ['tab' => 'Profile', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'profile' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Profile</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('change-password.index', ['tab' => 'Change Password', 'flag' => 'true']) }}" class="nav-link {{ request('tab') == 'change-password' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Change Password</p>
                      </a>
                  </li>


                </ul>
              </li>


              @can('manage-client-passwords')

              <li class="nav-item {{
                  request()->routeIs('website.*')
                      ? 'menu-open'
                      : ''
              }}">

                  <a href="#"
                    class="nav-link {{ request()->routeIs('website.*') ? 'active' : '' }}">

                      <i class="nav-icon bi bi-globe"></i>

                      <p>
                          Website
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>

                  </a>

                  <ul class="nav nav-treeview">

                      <li class="nav-item">

                          <a
                              href="{{ route('website.photo-gallery.index') }}"
                              class="nav-link {{
                                  request()->routeIs('website.photo-gallery.*')
                                      ? 'active'
                                      : ''
                              }}"
                          >

                              <i class="nav-icon bi bi-images"></i>

                              <p>Photo Gallery</p>

                          </a>

                      </li>

                  </ul>

              </li>

              @endcan





              {{-- Database Backup (Livewire modal) --}}
              @can('manage-client-passwords')
              <li class="nav-item">
                  <a
                      href="#"
                      class="nav-link"
                      data-bs-toggle="modal"
                      data-bs-target="#databaseBackupConfirmModal"
                      aria-controls="databaseBackupConfirmModal"
                      onclick="event.preventDefault()"
                  >
                      <i class="nav-icon bi bi-database-down"></i>
                      <p>Database Backup</p>
                  </a>
              </li>
              @endcan


              <li class="nav-item">
                <a onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link">
                  <i class="nav-icon bi bi-arrow-left-square"></i>
                  <p>Logout</p>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
                </form>
              </li>

            </ul>
        <!--end::Sidebar Menu-->
        </nav>

        {{-- Mount the Livewire backup component ONCE. Its dialog teleports to <body>. --}}
        <livewire:admin.database-backup />
</div>