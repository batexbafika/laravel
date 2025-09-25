<!DOCTYPE html>
<html>
    <head>
        <title>Calculator with laravel 12!</title>
        <link href="{{asset('bootstrap.min.css')}}" rel="stylesheet">
    </head>
<body>

    <div class="container-fluid border justify-content-center align-items-cnter">
    
    <h1 > Calculator with laravel-blade</h1>
    
            @if($errors->any())
            <div class="border p-5 text-red">
                <ul>
                 @foreach ($errors->all() as $error)
                 <li> {{$error}}</li>
                 @endforeach
                </ul>
            </div>
            @endif
           
         
        <form method = "POST" action = "{{route('calculate.calculating')}}">
               @csrf
        <input name = "number1" type="number" value="{{old('number1', $number1 ?? '')}}" placeholder="First Number" required>
            <select name="operator" required>
                <option value='add' {{($operator ?? '')=='add'? 'selected':''}}>+</option>
                <option value='sub' {{($operator ?? '')=='sub'? 'selected':''}}>-</option>
                <option value='mul' {{($operator ?? '')=='mul'? 'selected':''}}>*</option>
                <option value='div' {{($operator ?? '')=='div'? 'selected':''}}>/</option>
            </select>   

        <input name = "number2" type="number" value="{{old('number2', $number2 ?? '')}}" placeholder="Second Number" required>
        <button type="submit" class="btn btn-secondary">Answer</button>

        </form>
        
        @isset($result)
           <div class="border p-2 bg-light mt-3 text-red">
            <h2 class="color-red text-red fs-4 color-primary">Answer: {{$result}} </h2>
           </div>
        @endisset
         
     </div>
</body>
</html>    
