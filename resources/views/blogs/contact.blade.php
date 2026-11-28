@extends('main')

@section('container')

    @include('bread')

    <div class="contact">
        @if (Session::has('success'))
        <div class="container">
            <div class="alertMessages">
               <span>{{ Session::get('success') }}</span>
            </div>
        </div>
        @endif

        @if (Session::has('error') || $errors->any())
        <div class="container">
            <div class="alertMessages err">
               <span>
                  @if (Session::has('error'))
                      {{ Session::get('error') }}
                  @else
                      {{ $errors->first() }}
                  @endif
               </span>
            </div>
        </div>
        @endif
        <div class="container">
          <div class="contact__container">
            <div class="contact__container__wrapper">
              <h2 class="contact__container__heading">{{ $data->title }}</h2>
              <ul class="contact__container__list">
                <li class="contact__container__list-item">
                  <i class="fas fa-map-marker-alt"></i>
                  <b>Dịa chỉ:</b> {{ $data->address }}
                </li>
                <li class="contact__container__list-item">
                  <i class="fas fa-mobile-alt"></i>
                  <b>Liên hệ:</b> {{ $data->phone }}
                </li>
                <li class="contact__container__list-item">
                  <i class="fas fa-envelope"></i>
                  <b>Email:</b> {{ $data->email }}
                </li>
              </ul>

              <form action="{{ route('contact.store') }}" method="POST" class="contact__container__form">
                @csrf
                <h3 class="contact__container__lable">liên hệ với chúng tôi</h3>
                <input
                  type="text"
                  name="name"
                  value="{{ old('name') }}"
                  class="contact__container__form-input"
                  placeholder="Họ và tên*"
                  required
                />
                <input
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  class="contact__container__form-input"
                  placeholder="Email*"
                  required
                />
                <input
                  type="text"
                  name="phone"
                  value="{{ old('phone') }}"
                  class="contact__container__form-input"
                  placeholder="Số điện thoại"
                />
                <textarea
                  name="content"
                  id="content"
                  rows="5"
                  class="contact__container__form-input contact__container__form-input--textare"
                  placeholder="Nội dung*"
                  required
                >{{ old('content') }}</textarea>

                <button type="submit" class="btn contact__container__form-btn">
                  Gửi liên hệ của bạn
                </button>
              </form>
            </div>

            <div class="contact__container__wrapper">
              <div class="contact__container__map">
                {!! $data->google_map !!}
              </div>
            </div>
          </div>
          <div class="contact__container__bottom"></div>
        </div>
      </div>
@endsection
