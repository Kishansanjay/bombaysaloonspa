<option> Show all </option>
@foreach($data as $dt)
    <option value="{{$dt->id}}">{{$dt->title}}--{{$dt->id}}</option>
@endforeach