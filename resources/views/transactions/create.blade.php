@extends('layouts.app')
@section('title', 'Nhập Hóa Đơn')

@section('content')
<div class="card" style="max-width: 1000px;">
    <h1>Phiếu Tính Tiền Dịch Vụ</h1>
    
    @if(session('success'))
        <div style="background:rgba(16,185,129,0.15); border:1px solid var(--success); border-radius:10px; padding:14px; margin-bottom:20px; color:var(--success);">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('transactions.store') }}" id="transaction-form">
        @csrf
        <div class="grid-2">
            <div class="form-group">
                <label>Ngày giao dịch</label>
                <input type="date" name="date" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Thợ thực hiện</label>
                <select name="worker_id" id="worker_id" required>
                    <option value="">-- Chọn Thợ --</option>
                    @foreach($workers as $w)
                        <option value="{{ $w->id }}" 
                            data-comm-normal="{{ $w->comm_cut_normal }}"
                            data-comm-kid="{{ $w->comm_cut_kid }}"
                            data-comm-teen="{{ $w->comm_cut_teen }}"
                            data-comm-product="{{ $w->comm_product }}"
                            data-comm-machine="{{ $w->comm_machine }}"
                            data-prod-pct="{{ $w->is_product_percent ? '1' : '0' }}"
                            data-mach-pct="{{ $w->is_machine_percent ? '1' : '0' }}"
                        >{{ $w->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Tên Khách Hàng (Tùy chọn)</label>
                <input type="text" name="customer_name" placeholder="VD: Anh Minh">
            </div>
            <div class="form-group">
                <label>SĐT Khách (Tùy chọn)</label>
                <input type="text" name="customer_phone" placeholder="09xxxx">
            </div>
        </div>

        <hr style="border:0; border-top:1px solid var(--glass-border); margin: 24px 0;">

        <div class="grid-2">
            <div class="form-group">
                <label>Dịch Vụ (giữ Ctrl để chọn nhiều)</label>
                <select name="services[]" id="services" multiple>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}" 
                                data-price="{{ $s->price }}" 
                                data-type="{{ $s->type }}" 
                                data-fixed="{{ $s->fixed_commission }}">
                            {{ $s->name }} — {{ number_format($s->price) }} đ [{{ $s->type }}]
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Sản Phẩm (giữ Ctrl để chọn nhiều)</label>
                <select name="products[]" id="products" multiple>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" 
                                data-price="{{ $p->price }}" 
                                data-category="{{ $p->category }}">
                            {{ $p->name }} — {{ number_format($p->price) }} đ [Tồn: {{ $p->stock }}]
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="totals-box">
            <div class="total-line">
                <span>Tổng Dịch Vụ:</span>
                <span id="lb_service_total">0 đ</span>
            </div>
            <div class="total-line">
                <span>Tổng Sản Phẩm:</span>
                <span id="lb_product_total">0 đ</span>
            </div>
            <div class="total-line" style="color:var(--success);">
                <span>Hoa Hồng Thợ (ước tính):</span>
                <span id="lb_commission">0 đ</span>
            </div>
            <div class="total-line grand">
                <span>TỔNG THANH TOÁN:</span>
                <span id="lb_total_bill">0 đ</span>
            </div>
        </div>

        <div style="margin-top: 32px; text-align: right;">
            <button type="submit" class="btn" style="padding: 16px 40px; font-size:18px;">💾 Lưu Hóa Đơn</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const workerSelect = document.getElementById('worker_id');
    const servicesSelect = document.getElementById('services');
    const productsSelect = document.getElementById('products');

    const fmt = (num) => new Intl.NumberFormat('vi-VN').format(Math.round(num)) + ' đ';

    function calculate() {
        // GET WORKER INFO
        let commNormal = 0, commKid = 0, commTeen = 0, commProduct = 0, commMachine = 0;
        let isProdPct = false, isMachPct = false;
        if (workerSelect.selectedIndex >= 0) {
            const opt = workerSelect.options[workerSelect.selectedIndex];
            if (opt.value) {
                commNormal  = parseFloat(opt.getAttribute('data-comm-normal')  || 0);
                commKid     = parseFloat(opt.getAttribute('data-comm-kid')     || 0);
                commTeen    = parseFloat(opt.getAttribute('data-comm-teen')    || 0);
                commProduct = parseFloat(opt.getAttribute('data-comm-product') || 0);
                commMachine = parseFloat(opt.getAttribute('data-comm-machine') || 0);
                isProdPct   = opt.getAttribute('data-prod-pct') === '1';
                isMachPct   = opt.getAttribute('data-mach-pct') === '1';
            }
        }

        // SERVICES
        let serviceTotal = 0;
        let serviceCommission = 0;

        Array.from(servicesSelect.selectedOptions).forEach(opt => {
            let p     = parseFloat(opt.getAttribute('data-price') || 0);
            let type  = opt.getAttribute('data-type');
            let fixed = parseFloat(opt.getAttribute('data-fixed') || 0);
            serviceTotal += p;

            if (fixed > 0) {
                serviceCommission += fixed;
            } else {
                switch (type) {
                    case 'HoaChat':         serviceCommission += p * 0.3; break;
                    case 'CatThuong':       serviceCommission += commNormal; break;
                    case 'CatTreEm':        serviceCommission += commKid; break;
                    case 'CatViThanhNien':  serviceCommission += commTeen; break;
                }
            }
        });

        // PRODUCTS
        let productTotal = 0;
        let productCommission = 0;

        Array.from(productsSelect.selectedOptions).forEach(opt => {
            let p   = parseFloat(opt.getAttribute('data-price') || 0);
            let cat = opt.getAttribute('data-category');
            productTotal += p;
            if (cat === 'machine') {
                productCommission += isMachPct ? (p * commMachine / 100) : commMachine;
            } else {
                productCommission += isProdPct ? (p * commProduct / 100) : commProduct;
            }
        });

        let totalCommission = serviceCommission + productCommission;
        let totalBill       = serviceTotal + productTotal;

        document.getElementById('lb_service_total').innerText = fmt(serviceTotal);
        document.getElementById('lb_product_total').innerText = fmt(productTotal);
        document.getElementById('lb_commission').innerText    = fmt(totalCommission);
        document.getElementById('lb_total_bill').innerText    = fmt(totalBill);
    }

    workerSelect.addEventListener('change', calculate);
    servicesSelect.addEventListener('change', calculate);
    productsSelect.addEventListener('change', calculate);
});
</script>
@endpush
