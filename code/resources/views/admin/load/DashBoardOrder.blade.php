@if(isset($data) && count($data) > 0)
    @foreach($data as $dt)
        @php
            $coupon = !empty($dt->coupon) ? json_decode($dt->coupon, true) : [];
            $userdata = !empty($dt->user) ? json_decode($dt->user) : null;
            $delivery = !empty($dt->delivery_address) ? json_decode($dt->delivery_address) : null;
            $udata = \App\Helper\Helper::websiteUserData($dt->customer);
            $fallbackUser = (!empty($udata) && isset($udata[0])) ? $udata[0] : null;
            $addressParts = array_filter([
                optional($delivery)->address ?? optional($fallbackUser)->address,
                optional($delivery)->city ?? optional($fallbackUser)->city,
                optional($delivery)->state ?? optional($fallbackUser)->state,
                optional($delivery)->postcode ?? optional($fallbackUser)->postcode,
            ]);
            $orderContents = \App\Helper\Helper::GetOrderContent($dt->id) ?? [];
        @endphp
        <tr>
            <td width="10%" class="text-center font-weight-semibold text-primary">
                #{{ str_pad($dt->order_no, 4, '0', STR_PAD_LEFT) }}
            </td>
            <td width="10%" class="text-center text-nowrap">
                {{ $dt->date ? date('F d, Y', strtotime($dt->date)) : '-' }}
            </td>
            <td width="15%">
                {{ optional($userdata)->name ? ucfirst(optional($userdata)->name) : '-' }}
            </td>
            <td width="15%">
                <address class="address mb-0 text-muted small">
                    {{ !empty($addressParts) ? implode(', ', $addressParts) : '-' }}
                </address>
            </td>
            <td width="15%">
                @foreach($orderContents as $product)
                    <h6 class="prodname mb-1 font-weight-normal">
                        {{ data_get($product, 'name') }},
                        <span class="badge bg-soft-secondary text-dark">{{ data_get($product, 'quantity', 0) }} Qty</span>
                    </h6>
                @endforeach
            </td>
            <td width="10%" class="text-center font-weight-semibold">
                <i class="fas fa-dollar-sign mr-1 text-muted"></i>{{ \App\Helper\Helper::GetCouponOrderTotal($dt->id, data_get($coupon, 'coupon_on'), data_get($coupon, 'value'), $dt->shipping_charge, $dt->wallet_amt) }}
            </td>
            <td width="10%">&nbsp;</td>
            <td width="15%" class="text-center">
                <span class="badge bg-soft-info text-info text-uppercase">{{ strtoupper($dt->order_from ?? '-') }}</span>
            </td>
            <td width="10%" class="text-center">
                <a href="{{ route('Website.Order.Invoice', [$dt->id]) }}" orderId="{{ $dt->id }}" target="_blank" class="action-icon btn btn-icons pickOrder" id="InvoiceButton" style="width: auto; padding: 0 10px;" title="Pick Order">
                    <i class="fas fa-truck mr-1"></i> Pick
                </a>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="9" class="text-center text-muted py-4 font-weight-semibold">No Records Found</td>
    </tr>
@endif
