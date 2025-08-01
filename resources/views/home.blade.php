<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Catholic Shop - Ecommerce </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
        <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    </head>
    <body>
        <nav class="navbar navbar-light navbar-expand-md bg-light pl-5 pr-5 mb-5">
            <a href="#" class="navbar-brand">Catholic Shop</a>
            <div class="collapse navbar-collapse">
                <div class="navbar-nav">
                    <a class="nav-link" href="{{route('home')}}">HOME</a>
                    <a class="nav-link" href="{{route('categoria')}}">Categorias</a>
                    <a class="nav-link" href="{{route('cadastrar')}}">Cadastrar</a>
                </div>
            </div>
            <!-- olhar aqui o icone dps -->
            <a href="#" class="btn btn-sm"><i class="bi bi-cart"></i></a>
        </nav>

        <div class="container">
            <div class="row">
                @if(isset($lista))
                    @foreach($lista as $prod)
                        <div class="col-3 mb-3">
                            <div class="card">
                                <img src="{{ asset($prod->foto) }}" alt="" class="card-img-top" />
                                <div class="card-body">
                                    <h6 class="card-title">{{ $prod->nome }} - R${{ $prod->valor}}</h6>
                                    <a href="#" class="btn btn-sm btn-secondary">Adicionar Item</a>
                                </div>
                            </div>
                        </div>
                @endforeach
                @endif
            </div>
        </div>
    </body>
</html>