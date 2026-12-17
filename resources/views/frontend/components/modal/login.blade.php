<div class="modal fade" id="modalLogin" tabindex="-1" aria-labelledby="modalLoginLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="{{ route('front.login') }}">
            <div class="modal-content">
                <div class="modal-body">
                    <h5 class="m-auto text-center mb-5">تسجيل الدخول</h5>
                    @csrf
                    <div class="form-row">

                        <div class="col-md-12 mb-3">
                            <input type="email" name="email" class="form-control" placeholder="البريد الالكتروني" />

                            @if($errors->has('email'))
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            @endif
                        </div>

                        <div class="col-md-12 mb-3">
                            <input type="password" name="password" class="form-control" id="validationServer02" placeholder="كلمة المرور" />

                            @if($errors->has('password'))
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
                        </div>

                        <div class="col-lg-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="form-group form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                    <label class="form-check-label" for="exampleCheck1">تذكرنى</label>
                                </div>
                                <a href="" class="d-inline-block">هل نسيت كلمة السر ؟</a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <button class="btn btn__primary" type="submit">دخــول</button>
                        </div>
                        <div class="col-lg-12">
                            <p class="m-auto text-center">ليس لــديك حســاب ؟
                                <a href="{{ route('front.register') }}" class="register__link">
                                    سجــل الان
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('js')
<!--    <script>
        $(document).ready(function (){
            if ( '{{ $errors->has('email') }}' || '{{ $errors->has('password') }}' ){
                $('#modalLogin').modal('show');
            }
        });
    </script>-->
@endpush
