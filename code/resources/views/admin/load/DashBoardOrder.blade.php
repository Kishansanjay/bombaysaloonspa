<?php
if(isset($data)){
    if(count($data)>0){
?>
@foreach($data as $dt)
    <?php $coupon = json_decode($dt->coupon, true); ?>
<tr>
    <td width="10%" class="text-center">#{{str_pad($dt->order_no,4,0,STR_PAD_LEFT)}}</td>
    <td width="10%" class="text-center">{{date('F d Y',strtotime($dt->date))}}</td>
    <td width="15%" class=""><?php if($dt->user==""||$dt->user==null){}else{ $userdata = json_decode($dt->user); echo ucfirst($userdata->name); }?></td>
    <td width="15%"><?php  $delivery = json_decode($dt->delivery_address); $udata = \App\Helper\Helper::websiteUserData($dt->customer); ?>
    <address class="address"><?php
           if($delivery->address==null){ echo $udata[0]->address; }else{ echo $delivery->address.", "; }
           if($delivery->city==null){ echo $udata[0]->city; }else{ echo $delivery->city.", "; }
           if($delivery->state==null){ echo $udata[0]->state; }else{ echo $delivery->state.", "; }
           if($delivery->postcode==null){ echo $udata[0]->postcode; }else{ echo $delivery->postcode; }
    ?></address>
    </td>
    <td width="15%">
        <?php $product = \App\Helper\Helper::WebsiteOrderAddToCart($dt->id); ?>
        @foreach(\App\Helper\Helper::GetOrderContent($dt->id) as $product)
            <?php //print_r($product); ?>
            <h6 class="prodname">{{$product['name']}} , <?php echo $product->quantity." Qty"; ?></h6>
        @endforeach
    </td>
{{--    <td width="10%" class="text-center">{{\App\Helper\Helper::GetOrderTotal($dt->id)}} $</td>--}}
    <td width="10%" class="text-center"><i class="fas fa-dollar-sign"></i>{{\App\Helper\Helper::GetCouponOrderTotal($dt->id, $coupon['coupon_on'], $coupon['value'],$dt->shipping_charge,$dt->wallet_amt)}}</td>
    <td width="10%">&nbsp;</td>
    <td width="15%" class="text-center"><?php echo strtoupper($dt->order_from); ?></td>
    <td width="10%" class="text-center">
        <a href="{{route('Website.Order.Invoice',[$dt->id])}}" orderId="{{$dt->id}}" target="_blank" class="btn btn-icons pickOrder" id="InvoiceButton"><i class="fas fa-truck"></i> Pick</a>
    </td>
</tr>
@endforeach
<?php
   }else{
?>
    <tr>
        <td colspan="9" align="center"><b class="font-weight-bold">No Records Found</b></td>
    </tr>
<?php
    }
}else{
?>
<tr>
    <td colspan="9" align="center"><b class="font-weight-bold">No Records Found</b></td>
</tr>
<?php
}
?>
