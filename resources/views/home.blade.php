
    @extends("layouts.master")

    @section("contenuto")

    <div class="container">
        <h1>Movies</h1>

        @if($movies->count())                                                                       {{-- se ci sono film nel database --}}
            @php
                $columns = array_keys($movies->first()->getAttributes());                           // Ottengo i nomi delle colonne dal primo film
            @endphp

            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">

                    <thead class="table-dark">
                        <tr>
                            @foreach($columns as $col)
                                <th scope="col">{{ ucfirst(str_replace('_', ' ', $col)) }}</th>     {{-- ucfirst per rendere la prima lettera maiuscola, str_replace per sostituire gli underscore con spazi --}}
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($movies as $movie)                                                 {{-- creo una riga per ogni film --}}
                            <tr>
                                <x-movie
                                    :movie="$movie"
                                    :columns="$columns"
                                />


                                                        {{-- componente card, con passaggio dei dati tramite attributi --}}

                                    {{-- :index="$loop->index" --}}       {{-- $loop è una variabile globale del ciclo, qui restituisce l'indice dell'elemento corrente passandolo al componente card--}}


                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @else
            <p class="text-muted">Nessun film disponibile.</p>
        @endif
    </div>
    @endsection

