
{{-- COMPONENTE MOVIE PER SINGOLA RIGA DELLA TABELLA --}}
@foreach($columns as $col)  {{-- accesso dinamico alle proprietà del film tramite il nome della colonna --}}

    {{-- GESTIONE VOTO CON STELLE --}}
    @if($col === "vote")
        @php
            $rating = round($movie->vote) / 2;
        @endphp
        <td>
        @for($i = 0; $i < 5; $i++)

            @if($i < floor($rating))                   {{-- floor -> se il contatore è minore del voto/2 arrotondato per difetto, visualizzo una stella piena --}}
                <i class="bi bi-star-fill"></i>

            @elseif($i < ceil($rating))                {{-- ceil ->se il contatore è minore del voto/2 arrotondato per eccesso, visualizzo una mezza stella --}}
                <i class="bi bi-star-half"></i>

            @else
                <i class="bi bi-star"></i>       {{-- se il contatore è maggiore o uguale al voto/2 arrotondato per eccesso, visualizzo una stella vuota --}}
            @endif

        @endfor
        {{ $movie->vote }}
        </td>


    @else
        <td>{{ $movie[$col] }}</td>
    @endif

@endforeach
