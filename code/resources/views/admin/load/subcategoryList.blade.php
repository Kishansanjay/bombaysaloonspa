<option>--Select SubCategory--</option>
@foreach($data as $dt)
<optgroup label="{{$dt->title}}">
    @foreach(\App\Helper\Helper::getChildcategoryList($dt->id) as $st)
        <option value="{{$st->id}}" <?php if(isset($stockCat)) if($st->id == $stockCat) echo "selected"; ?>>{{$st->title}}</option>
    @endforeach
</optgroup>
@endforeach