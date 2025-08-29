<footer class="footer footer--two footer--dark">
    <div class="container">
        <div class="row justify-content-between footer__top">
            <div class="col-12 col-lg-4">
                <div class="footer__contact footer__widget">
                    <div class="contacts_wrap">
                        <h5 class="footer__widget-title">About</h5>
                        <div class="footer__bio">
                            <p><span class="about_text" id="footer_bio">{{$welcome_section->content}}</span> <a class="read-more" href="{{url('about_us')}}" target="blank">read more</a></p>                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-2">
                <div class="footer__widget">
                    <h5 class="footer__widget-title">Quick Links</h5>
                    <ul class="footer__list">
                        <li class="footer__list-item"><a href="{{ route('aboutUs') }}"
                                class="footer__list-link">About</a></li>
                        <li class="footer__list-item"><a href="{{ route('Gallery') }}"
                                class="footer__list-link">Gallery</a></li>
                        {{-- <li class="footer__list-item"><a href="{{ route('Vote') }}" class="footer__list-link">Vote
                                Now</a></li> --}}
                        <!-- <li class="footer__list-item"><a href="{{ route('Register') }}" class="footer__list-link">Meterologists</a></li> -->
                        <li class="footer__list-item"><a href="{{ route('contactUs') }}"
                                class="footer__list-link">Contact Us</a></li>

                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-2">
                <div class="footer__widget">
                    <h5 class="footer__widget-title">Service</h5>
                    <ul class="footer__list">
                        <!-- <li class="footer__list-item"><a href="#" class="footer__list-link">Blog</a></li> -->
                        <li class="footer__list-item"><a href="{{ route('termsConditions') }}"
                                class="footer__list-link">Terms and Condition</a></li>
                        <!-- <li class="footer__list-item"><a href="#" class="footer__list-link">Faq's</a></li> -->
                        <li class="footer__list-item"><a href="{{ route('privacyPolicy') }}"
                                class="footer__list-link">Privacy Policy</a></li>


                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="footer__contact footer__widget">
                    <div class="contacts_wrap">
                        <h5 class="footer__widget-title">Contact Info</h5>

                        <ul class="footer__info info-list">
                            <li class="info-list__item">
                                <i class="info-list__icon fas fa-map-marker"></i>
                                <span class="info-list__data">{{$data->address}}</span>
                            </li>
                            <li class="info-list__item">
                                <i class="info-list__icon  fas fa-phone"></i>
                                <span class="info-list__data"><a href="tel:123456789">{{$data->phone}}</a></span>
                            </li>
                            <li class="info-list__item">
                                <i class="info-list__icon  fas fa-map-marker"></i>
                                <span class="info-list__data"><a
                                        href="mailto:contact@example.com">{{$data->email}}</a></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer__copyright">
            <div class="row justify-content-between">
                <div class="col-12 col-lg-6">
                    <div class="footer__copy">{{ date('Y') }} ©&nbsp;<a href="#">Weather</a>. All rights reserved.
                    </div>
                </div>
                <div class="footer__social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>


<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAZayBd_1QMbIZpRgTc9-QDvtrmuA-w-xI&libraries=places"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="{{ url('assets/front/js/js-bundle.js') }}"></script>
<script src="{{ url('assets/front/js/main.js') }}"></script>
<script src="{{ url('assets/front/js/custom_script.js') }}"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
    $(document).ready(function() {
        $("#myBtn").click(function() {
            $("#myModal").modal();
        });

        var autocomplete;
        var options = {
            types: ['(cities)'],
        };

        var input = document.getElementById('city');
        var autocomplete = new google.maps.places.Autocomplete(input,options);

        $('#city').keyup(function(event) {
            if ((event.keyCode || event.which) == 13) {
                event.preventDefault();
                return false;
            }
        });
        
        autocomplete.addListener('place_changed', function (e) {
            var place = autocomplete.getPlace();
            // place variable will have all the information you are looking for.
            /* console.log("autocomplete----------->>",place.geometry['location'].lat(),"----------------------",place.geometry['location'].lng());
            console.log("autocomplete----------->>",place); */
            //$('#city_lat').val(place.geometry['location'].lat());
            //$('#city_long').val(place.geometry['location'].lng());
            /* document.getElementById("latitude").value = place.geometry['location'].lat();
            document.getElementById("longitude").value = place.geometry['location'].lng(); */
            
            var formattedAddress = place.formatted_address;

            console.log("token",$('meta[name="csrf-token"]').attr('content'));
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                method: "post",
                url: "<?php echo env('APP_URL');?>homepage", // need to create this route
                data: {"latitude":place.geometry['location'].lat(),"longitude":place.geometry['location'].lng()},
                dataType: 'json',
                /* contentType: false,
                processData: false, */
                success: function(data) {
                    console.log("result--",data);
                    $('#orgTemp').text(data)
                    $('#place').text(formattedAddress)
                },
                error: function(data_err, statusText, xhr) {
                    // console.log("data----------",data_err.responseText);
                }
            })
            
        });

        $(".pac-item").click(function() {
            var selectedVal = $("#city").val();
            console.log(selectedVal);
        });
    });


/* function getCoordinates(address){
    fetch("https://maps.googleapis.com/maps/api/geocode/json?latlng=28.6167,77.3886&key=AIzaSyDUGl1Y_ak1ZZXt7XGTf-g45O0OimHCKqo")
    .then(response => response.json())
    .then(data => {
    //   const latitude = data.results.geometry.location.lat;
    //   const longitude = data.results.geometry.location.lng;
      console.log(data.results)
    })
}

getCoordinates(); */

    var name = $('#footer_bio').text();
    if (name.length > 50) {
        var shortname = name.substring(0, 200) + " ...";
        $('#footer_bio').replaceWith(shortname);
    }


    $(function() {
        var header = 300;
        $(window).scroll(function() {
            var scroll = getCurrentScroll();
            if (scroll >= header) {
                $('.logoadd').addClass('showw');
                $('.origLogo').addClass('origShow');
            } else {
                $('.logoadd').removeClass('showw');
                $('.origLogo').removeClass('origShow');
            }
        });

        function getCurrentScroll() {
            return window.pageYOffset;
        }
    });

    
    function submitForm() {
        grecaptcha.execute('{{ env('RECAPTCHA_SITE_KEY') }}', { action: 'contact_submit' })
            .then(function(token) {
                document.getElementById('recaptcha').value = token;
                document.forms[0].submit();
            });
    }
</script>
</body>

</html>
