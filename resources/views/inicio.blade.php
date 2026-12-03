@extends ('master')
@section('title', 'Cafetis')
@section('header', 'CAFETIS')
@section('content')
    <div class="row align-items-center my-4">
        <!-- Columna del texto -->
        <div class="col-md-6">
            <h2>La mejor cafetería del CETis</h2>
            <p class="lead">Disfruta de las delicias que ofrecen doña Sofi, Majo's coffee y Alma's coffee</p>
            <a href="#" class="btn text-white" style="background-color: #6d0e0e;">Ver Menú</a>
        </div>

        <!-- Columna de la imagen -->
        <div class="col-md-6 text-center">
            <img src="{{ asset('img/baguette.jpg') }}" alt="Baguette de Majo's coffee" class="img-fluid rounded shadow">
        </div>
    </div>
@endsection