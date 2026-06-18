@if($results)
    <option value="0">اختار</option>
    @foreach($results as $result)
        <option value="{{$result->id}}">{{$result->name_ar}}</option>
    @endforeach
@endif
