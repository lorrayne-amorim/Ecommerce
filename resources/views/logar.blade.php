@extends("layout")
@section("conteudo")
@section("script.js")
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(function(){
        $("#cpf").mask("000.000.000-00")
        $("#cep").mask("000000-000")
    })
</script>
@endsection
<div class="col-12">
    <h2 class="bb-3">Logar sistema</h2>

    <form action="{{ route('logar') }}" method="post">
        @csrf
        <div class="form-group">
            Login:
            <input type="text" name="login" id="cpf" class="form-control" />
        </div>

         <div class="form-group">
            Senha:
            <input type="password" name="password" class="form-control" />
        </div>

        <input type="submit" value="Logar" class="btn btn-lg btn-primary">
    </form>
</div>
@endsection