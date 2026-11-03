<div class="gx-dashboard">
<style>
.gx-dashboard{--gx-ink:#172b4d;--gx-muted:#718096;--gx-line:rgba(100,116,139,.16);--gx-surface:var(--bs-body-bg,#fff);color:var(--bs-body-color,#172b4d)}
.gx-dashboard .gx-hero{background:linear-gradient(120deg,#102f62,#195aa1 65%,#1689a6);border-radius:18px;padding:26px 30px;color:#fff;position:relative;overflow:hidden}
.gx-dashboard .gx-hero:after{content:"";position:absolute;right:-65px;top:-115px;width:340px;height:340px;border:55px solid rgba(255,255,255,.06);border-radius:50%;pointer-events:none}
.gx-dashboard .gx-hero .gx-sub{color:rgba(255,255,255,.75)}
.gx-dashboard .gx-panel{border:1px solid var(--gx-line);border-radius:16px;box-shadow:0 5px 22px rgba(18,38,73,.045);background:var(--gx-surface);overflow:hidden}
.gx-dashboard .gx-panel-head{padding:19px 22px;border-bottom:1px solid var(--gx-line);display:flex;justify-content:space-between;align-items:center;gap:12px}
.gx-dashboard .gx-panel-title{font-size:1rem;font-weight:750;margin:0}
.gx-dashboard .gx-panel-body{padding:22px}
.gx-dashboard .gx-kpi{position:relative;overflow:hidden;border-radius:16px;padding:22px;min-height:158px;color:#fff;box-shadow:0 8px 22px rgba(22,54,100,.12)}
.gx-dashboard .gx-kpi:after{content:"";position:absolute;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.09);right:-65px;bottom:-90px}
.gx-dashboard .gx-kpi.blue{background:linear-gradient(135deg,#194f9c,#367de0)}
.gx-dashboard .gx-kpi.green{background:linear-gradient(135deg,#067a67,#19ad91)}
.gx-dashboard .gx-kpi.cyan{background:linear-gradient(135deg,#126c95,#2fa8d0)}
.gx-dashboard .gx-kpi.orange{background:linear-gradient(135deg,#a65b18,#e99c37)}
.gx-dashboard .gx-kpi-label{font-size:.86rem;opacity:.87}
.gx-dashboard .gx-kpi-value{font-size:clamp(1.35rem,2vw,1.9rem);font-weight:800;letter-spacing:-.03em;overflow-wrap:anywhere;margin-top:13px}
.gx-dashboard .gx-kpi-icon{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:rgba(255,255,255,.18);font-size:1.35rem}
.gx-dashboard .gx-activity{padding:17px;border:1px solid var(--gx-line);border-radius:13px;height:100%;background:rgba(148,163,184,.035)}
.gx-dashboard .gx-activity-value{font-size:1.45rem;font-weight:750;overflow-wrap:anywhere;margin-top:8px}
.gx-dashboard .gx-pill{font-size:.72rem;font-weight:700;padding:5px 10px;border-radius:30px;background:rgba(25,94,165,.09);color:#3685cd}
.gx-dashboard .gx-bar-track{height:9px;border-radius:10px;background:rgba(148,163,184,.16);overflow:hidden}
.gx-dashboard .gx-bar-fill{height:100%;border-radius:10px;min-width:0}
.gx-dashboard .gx-table{margin:0}
.gx-dashboard .gx-table thead th{background:rgba(148,163,184,.07);color:var(--bs-secondary-color,#66758c);font-size:.75rem;text-transform:uppercase;letter-spacing:.045em;border-bottom:0;padding:13px 18px;white-space:nowrap}
.gx-dashboard .gx-table tbody td,.gx-dashboard .gx-table tfoot td{padding:14px 18px;vertical-align:middle;border-color:var(--gx-line)}
.gx-dashboard .gx-type{display:inline-flex;align-items:center;gap:9px;font-weight:650}
.gx-dashboard .gx-dot{width:9px;height:9px;border-radius:50%;flex:none}
.gx-dashboard .gx-stat-caption{font-size:.78rem;color:var(--bs-secondary-color,#7b8796)}
.gx-dashboard .gx-amount{font-variant-numeric:tabular-nums;font-weight:700;white-space:nowrap}
.gx-dashboard .gx-filters .form-control{border-radius:9px}
.gx-dashboard .gx-muted{color:var(--bs-secondary-color,#718096)}
@media(max-width:575px){.gx-dashboard .gx-hero{padding:21px}.gx-dashboard .gx-panel-head,.gx-dashboard .gx-panel-body{padding:16px}.gx-dashboard .gx-kpi{min-height:138px}}
</style>

<div class="gx-hero mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="position-relative"><div class="small text-uppercase fw-semibold gx-sub mb-2" style="letter-spacing:.12em">Executive overview</div><h2 class="fw-bold mb-1">Globexa Capital Dashboard</h2><div class="gx-sub">Financial performance &amp; operational activity</div></div>
    <div class="position-relative px-3 py-2 rounded-3" style="background:rgba(255,255,255,.13)"><i class="bi bi-calendar3 me-2"></i>{{ now()->format('d M Y') }}</div>
</div>

<div class="gx-panel gx-filters mb-4">
    <div class="gx-panel-head"><h3 class="gx-panel-title"><i class="bi bi-sliders2 me-2 text-primary"></i>Dashboard Filters</h3><span class="gx-pill">Date range</span></div>
    <div class="gx-panel-body"><div class="row g-3 align-items-end">
        <div class="col-12 col-sm-5 col-md-4"><label class="form-label fw-semibold small">From Date</label><input type="date" class="form-control" wire:model.live="fromDate"></div>
        <div class="col-12 col-sm-5 col-md-4"><label class="form-label fw-semibold small">To Date</label><input type="date" class="form-control" wire:model.live="toDate"></div>
        <div class="col-12 col-sm-2 col-md-3"><button type="button" class="btn btn-outline-secondary w-100" wire:click="clearFilters"><i class="bi bi-arrow-counterclockwise me-1"></i>Clear Filters</button></div>
    </div></div>
</div>

@php
    $overviewCards = [
        ['title'=>'Total Clients','value'=>number_format($clients['count'] ?? 0),'icon'=>'bi-people-fill','tone'=>'blue'],
        ['title'=>'Total Investments','value'=>'$ '.number_format($investments['amount'] ?? 0,2),'icon'=>'bi-graph-up-arrow','tone'=>'green'],
        ['title'=>'Total Deposits','value'=>'$ '.number_format($deposits['amount'] ?? 0,2),'icon'=>'bi-wallet2','tone'=>'cyan'],
        ['title'=>'Total Withdrawals','value'=>'$ '.number_format($withdrawals['amount'] ?? 0,2),'icon'=>'bi-cash-stack','tone'=>'orange'],
    ];
    $activityCards = [
        ['title'=>'New Clients','value'=>number_format($todayClients['count'] ?? 0),'icon'=>'bi-person-plus','color'=>'primary'],
        ['title'=>'Deposits Today','value'=>'$ '.number_format($todayDeposits['amount'] ?? 0,2),'icon'=>'bi-arrow-down-left-circle','color'=>'success'],
        ['title'=>'Withdrawals Today','value'=>'$ '.number_format($todayWithdrawals['amount'] ?? 0,2),'icon'=>'bi-arrow-up-right-circle','color'=>'danger'],
        ['title'=>'Investments Today','value'=>'$ '.number_format($todayInvestments['amount'] ?? 0,2),'icon'=>'bi-graph-up','color'=>'info'],
    ];
    $transactionSummaries = [
        ['label'=>'Deposits','data'=>$deposits,'color'=>'#14a68b','icon'=>'bi-arrow-down-left'],
        ['label'=>'Withdrawals','data'=>$withdrawals,'color'=>'#e5a03a','icon'=>'bi-arrow-up-right'],
        ['label'=>'Refunds','data'=>$refunds,'color'=>'#6185d8','icon'=>'bi-arrow-repeat'],
        ['label'=>'Transfers','data'=>$transfers,'color'=>'#8b70cf','icon'=>'bi-arrow-left-right'],
        ['label'=>'P2P','data'=>$p2ps,'color'=>'#28a2c4','icon'=>'bi-people'],
    ];
    $incomeSummaries = [
        ['label'=>'Daily Income','data'=>$dailyIncome,'color'=>'#2c74c9'],
        ['label'=>'Reference Income','data'=>$referenceIncome,'color'=>'#12a48d'],
        ['label'=>'Generation Income','data'=>$generationIncome,'color'=>'#8b70cf'],
        ['label'=>'Salary Income','data'=>$salaryIncome,'color'=>'#e29c39'],
        ['label'=>'IB Income','data'=>$ibIncome,'color'=>'#29a5c9'],
    ];
    $transactionMax = max(1, ...array_map(fn($row) => max(0, (float) ($row['data']['amount'] ?? 0)), $transactionSummaries));
    $incomeMax = max(1, ...array_map(fn($row) => max(0, (float) ($row['data']['amount'] ?? 0)), $incomeSummaries));
    $incomeRecordCount = array_sum(array_map(fn($row) => (int) ($row['data']['count'] ?? 0), $incomeSummaries));
@endphp

<div class="row g-3 mb-4">
    @foreach($overviewCards as $card)
        <div class="col-12 col-sm-6 col-xl-3"><div class="gx-kpi {{ $card['tone'] }} h-100">
            <div class="d-flex justify-content-between align-items-start"><div class="gx-kpi-label">{{ $card['title'] }}</div><span class="gx-kpi-icon"><i class="bi {{ $card['icon'] }}"></i></span></div>
            <div class="gx-kpi-value">{{ $card['value'] }}</div><div class="small mt-2" style="opacity:.75">Overview total</div>
        </div></div>
    @endforeach
</div>

<div class="gx-panel mb-4">
    <div class="gx-panel-head"><h3 class="gx-panel-title"><i class="bi bi-lightning-charge me-2 text-warning"></i>Today's Activity</h3><span class="gx-pill">Today</span></div>
    <div class="gx-panel-body"><div class="row g-3">
        @foreach($activityCards as $card)
            <div class="col-12 col-sm-6 col-xl-3"><div class="gx-activity">
                <div class="d-flex justify-content-between align-items-center"><span class="gx-stat-caption">{{ $card['title'] }}</span><i class="bi {{ $card['icon'] }} text-{{ $card['color'] }} fs-5"></i></div>
                <div class="gx-activity-value">{{ $card['value'] }}</div>
            </div></div>
        @endforeach
    </div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-xl-6"><div class="gx-panel h-100">
        <div class="gx-panel-head"><h3 class="gx-panel-title"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Transaction Overview</h3><span class="gx-pill">Amount comparison</span></div>
        <div class="gx-panel-body">
            @foreach($transactionSummaries as $row)
                @php $amount = (float) ($row['data']['amount'] ?? 0); $width = max(0, $amount) / $transactionMax * 100; @endphp
                <div class="mb-4 @if($loop->last) mb-0 @endif">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2"><div class="gx-type"><span class="gx-dot" style="background:{{ $row['color'] }}"></span>{{ $row['label'] }}</div><div class="text-end"><div class="gx-amount">$ {{ number_format($amount,2) }}</div><div class="gx-stat-caption">{{ number_format($row['data']['count'] ?? 0) }} records</div></div></div>
                    <div class="gx-bar-track"><div class="gx-bar-fill" style="width:{{ $width }}%;background:{{ $row['color'] }}"></div></div>
                </div>
            @endforeach
        </div>
    </div></div>
    <div class="col-12 col-xl-6"><div class="gx-panel h-100">
        <div class="gx-panel-head"><h3 class="gx-panel-title"><i class="bi bi-pie-chart me-2 text-success"></i>Income Distribution</h3><span class="gx-pill">By income type</span></div>
        <div class="gx-panel-body">
            <div class="rounded-3 p-3 mb-4" style="background:rgba(24,157,126,.08)"><div class="gx-stat-caption">Total Generated Income</div><div class="fs-3 fw-bold text-success">$ {{ number_format($totalGeneratedIncome,2) }}</div><div class="gx-stat-caption">{{ number_format($incomeRecordCount) }} income records</div></div>
            @foreach($incomeSummaries as $row)
                @php $amount = (float) ($row['data']['amount'] ?? 0); $width = max(0, $amount) / $incomeMax * 100; @endphp
                <div class="mb-3 @if($loop->last) mb-0 @endif">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2"><div class="gx-type"><span class="gx-dot" style="background:{{ $row['color'] }}"></span>{{ $row['label'] }}</div><div class="text-end"><div class="gx-amount">$ {{ number_format($amount,2) }}</div><div class="gx-stat-caption">{{ number_format($row['data']['count'] ?? 0) }} records</div></div></div>
                    <div class="gx-bar-track"><div class="gx-bar-fill" style="width:{{ $width }}%;background:{{ $row['color'] }}"></div></div>
                </div>
            @endforeach
        </div>
    </div></div>
</div>

<div class="gx-panel mb-4">
    <div class="gx-panel-head"><div><h3 class="gx-panel-title"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Financial Activity</h3><div class="gx-stat-caption mt-1">Latest transactions across your platform</div></div><span class="gx-pill">Recent</span></div>
    <div class="table-responsive"><table class="table table-hover gx-table align-middle">
        <thead><tr><th>Type</th><th>Transaction ID</th><th>Client / Sender</th><th>Receiver</th><th class="text-end">Amount</th><th class="text-end">Date</th></tr></thead>
        <tbody>
            @forelse($recentTransactions as $transaction)
                @php
                    $type = (string) ($transaction['type'] ?? 'Transaction');
                    $typeColor = match(strtolower($type)) {'deposit','deposits'=>'#0fa88d','withdrawal','withdrawals'=>'#dc9236','refund','refunds'=>'#6688d2','transfer','transfers'=>'#8a73ce','p2p'=>'#1e9bc2',default=>'#7c8999'};
                @endphp
                <tr>
                    <td><span class="gx-type"><span class="gx-dot" style="background:{{ $typeColor }}"></span>{{ $type }}</span></td>
                    <td class="fw-semibold">#{{ $transaction['id'] ?? '-' }}</td>
                    <td>{{ $transaction['client_id'] ?? '-' }}</td>
                    <td>{{ strtoupper($type) === 'P2P' ? ($transaction['receiver_id'] ?? '-') : '-' }}</td>
                    <td class="text-end gx-amount">$ {{ number_format($transaction['amount'] ?? 0,2) }}</td>
                    <td class="text-end text-nowrap gx-muted">{{ !empty($transaction['created_at']) ? \Carbon\Carbon::parse($transaction['created_at'])->format('d M Y, h:i A') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 gx-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i>No recent financial activity found.</td></tr>
            @endforelse
        </tbody>
    </table></div>
</div>
</div>