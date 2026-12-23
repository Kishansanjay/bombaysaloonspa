<option value="">--Select SubCategory--</option>
@if(isset($data))
    @foreach($data as $dt)
        <optgroup label="{{$dt->title}}">
            @foreach(\App\Helper\Helper::getChildcategoryList($dt->id) ?? [] as $st)
                <option value="{{$st->id}}" {{ (isset($stockCat) && $st->id == $stockCat) ? 'selected' : '' }}>{{$st->title}}</option>
            @endforeach
        </optgroup>
    @endforeach
@endif