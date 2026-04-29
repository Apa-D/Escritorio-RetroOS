@extends('layouts.main')

@section('content')
    <div class="panel-container">
        <form action="{{ route('panel_de_control.update') }}" method="POST">
            @csrf
            <div class="xp-window">
                <div class="xp-header">
                    <span class="xp-title">Panel de control</span>
                    <a href="{{ route('inicio') }}" class="xp-close">X</a>
                </div>

                <div class="xp-body">

                    <div class="section-title">Fondo de escritorio</div>
                    <div class="options-group">
                        @php
                            $fondos = [
                                'images/background/Wall_Windows.jpg',
                                'images/background/my_little_pony_background.png',
                                'images/background/Linux_backgruond.jpg',
                            ];
                        @endphp

                        @foreach ($fondos as $f)
                            <label class="option-item">
                                <input type="radio" name="background" value="{{ $f }}"
                                    {{ $panel->background == $f ? 'checked' : '' }} onchange="this.form.submit()">
                                <img src="{{ asset($f) }}" class="bg-img" alt="Fondo"
                                    onerror="this.src='https://via.placeholder.com/220x120?text=Fondo+Roto'">
                                @if ($panel->background == $f)
                                    <div class="badge-actual">Actual</div>
                                @endif
                            </label>
                        @endforeach
                    </div>

                    <div class="section-title">Avatar</div>
                    <div class="options-group">
                        @php
                            $avatares = [
                                'images/user_icon/User_icon_1.png',
                                'images/user_icon/any_cemar_user.png',
                                'images/user_icon/Pikachu_acid.jpg',
                            ];
                        @endphp

                        @foreach ($avatares as $a)
                            <label class="option-item" style="width: 100px;">
                                <input type="radio" name="avatar" value="{{ $a }}"
                                    {{ $panel->avatar == $a ? 'checked' : '' }} onchange="this.form.submit()">
                                <img src="{{ asset($a) }}" class="avatar-img" alt="Avatar"
                                    onerror="this.src='https://via.placeholder.com/100x100?text=Avatar+Roto'">
                                @if ($panel->avatar == $a)
                                    <div class="badge-actual">Actual</div>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
