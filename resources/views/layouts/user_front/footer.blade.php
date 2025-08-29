</div>

</div>

@livewireScripts
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAZayBd_1QMbIZpRgTc9-QDvtrmuA-w-xI&libraries=places"></script>
<script src="{{ url('assets/front_end/assets/js/tippy.all.min.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/jquery-3.3.1.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ url('assets/front_end/assets/js/uikit.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/simplebar.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/custom.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
{{-- Pusher config --}}
<script src="https://js.pusher.com/5.0/pusher.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js" integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://js.pusher.com/beams/1.0/push-notifications-cdn.js"></script>
<script>
    function voteWeather(evt, tabName) {
        var i, x, tablinks;
        x = document.getElementsByClassName("weekday");
        for (i = 0; i < x.length; i++) {
            x[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablink");
        for (i = 0; i < x.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" activeVote", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " activeVote";
    }


    var receiver_id = '';
    var message = '';
    var my_id = "{{ Auth::id() }}";

    $(document).ready(function() {
        // ajax setup form csrf token


        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
                cluster: 'ap2',
                forceTLS: true,
                encrypted: true
            });

        var channel = pusher.subscribe('my-channel');


        /* --------------------------------------------------------------------------- */

        channel.bind('my-event', function(data) {
            console.log(data);
            // alert(JSON.stringify(data));
            if (my_id == data.from) {
                $('#' + data.to).click();
            } else if (my_id == data.to) {
                if (receiver_id == data.from) {
                    // if receiver is selected, reload the selected user ...
                    $('#' + data.from).click();
                } else {
                    // if receiver is not seleted, add notification for that user
                    var pending = parseInt($('#' + data.from).find('.pending').html());

                    if (pending) {
                        $('#' + data.from).find('.pending').html(pending + 1);
                    } else {
                        $('#' + data.from).append('<span class="pending">1</span>');
                    }
                }
            }
        });

        $('.user').click(function() {
            $('.user').removeClass('active');
            $(this).addClass('active');
            $(this).find('.pending').remove();
            
            receiver_id = $(this).attr('id');
            $('.sendBtnWrapper').css('display','block');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "get",
                url: "messagelist/" + receiver_id, // need to create this route
                data: "",
                cache: false,
                success: function(data) {
                    // $('#messages').html(data);chatRight
                    // console.log(data);
                    $('.chatRight1').html(data);
                    scrollToBottomFunc();
                }
            });
        });

        var count = 0;
        $(document).on('keyup', '#input-text input', function(e) {
            message = $(this).val();
            // console.log("message----------",message, "receiver_id --------------",receiver_id);
            // check if enter key is pressed and message is not null also receiver is selected
            if (e.keyCode == 13 && message != '' && receiver_id != '') {

                $(this).val(''); // while pressed enter text box will be empty

                var datastr = "receiver_id=" + receiver_id + "&message=" + message;

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "post",
                    url: "messagechat", // need to create this post route
                    data: datastr,
                    cache: false,
                    success: function(data) {

                    },
                    error: function(jqXHR, status, err) {},
                    complete: function() {
                        scrollToBottomFunc();
                    }
                })
            }
        });
    });


    const options = {
        types: ['(cities)'],
    };

    var input = document.getElementById('city');
    var autocomplete = new google.maps.places.Autocomplete(input, options);

    // google.maps.event.addEventListener(window, 'load', initialize);

    autocomplete.addListener('place_changed', function() {
        var place = autocomplete.getPlace();
        console.log("autocomplete----------->>", place);
    });

    $(document).on('click', '.openModal', function() {
        var uid = $(this).attr('data-user_id');
        console.log(uid);
        $('#competitor_id').val(uid);
        $("#challengeVote").trigger("reset");
        $('#myChallengeModal').modal('show');
    });

    $(document).on('submit', '#challengeVote', function(e) {
        e.preventDefault();
        /* alert("Hello");
        return false; */
        var formData = $('#challengeVote').serialize();
        console.log("formData----------------", formData);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: "post",
            url: "challenge-vote-web", // need to create this post route
            data: formData,
            // cache: false,
            // enctype: 'multipart/form-data',
            // processData: false,  // Important!
            // contentType: false,
            success: function(data) {
                // console.log("data--------->>>>",data);
                if (data.success == true) {
                    toastr.success(
                        'Challenge submitted successfully!!!',
                    );

                    setTimeout(() => {
                        location.reload();
                    }, 2500);
                }
            },
            error: function(jqXHR, status, err) {
                //error: function(data, statusText, xhr) {
                console.log("err--------->>>>", err);
            },
            /* complete: function() {
                scrollToBottomFunc();
            } */
        })
    });

    $(document).on('submit', '#imgform', function(e) {
        e.preventDefault();
        var data = $('.chatUplFile').val();
        var img_upload = $('#img_upload').val();
        var messagecount = $('#chatmessage').val(); //$(this).val();
        var f_data = new FormData($('#imgform')[0]);
        f_data.append('receiver_id', receiver_id);

        console.log(messagecount);

        // if (messagecount != '' && receiver_id != '') {
        if (receiver_id != '') {
            if (messagecount.length > 0) {
                var message = $('#chatmessage').val();
                var datastr = f_data;
            } else {
                if (img_upload == 1) {
                    var datastr = f_data;
                }
            }
            console.log(datastr);
            $.ajax({
                type: "post",
                url: "message_chat", // need to create this post route
                data: datastr,
                cache: false,
                // enctype: 'multipart/form-data',
                processData: false, // Important!
                contentType: false,
                success: function(data) {
                    // e.abort();

                },
                error: function(jqXHR, status, err) {},
                complete: function() {
                    $('#chatmessage').val('');
                    scrollToBottomFunc();
                }
            })
        }
    });



    // make a function to scroll down auto
    function scrollToBottomFunc() {
        /* $('.message-wrapper').animate({
            scrollTop: $('.message-wrapper').get(0).scrollHeight
            scrollTop: $('.message-wrapper').scrollTop()
        }, 50); */
        // $('.converWrapper').scrollTop();
        $(".converWrapper").animate({
            scrollTop: $(".converWrapper").get(0).scrollHeight
        }, 50);
    }

    function ouProfileTab(evt, tabName) {
        var i, x, tablinks;
        x = document.getElementsByClassName("otherUserProfie");
        for (i = 0; i < x.length; i++) {
            x[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablink");
        for (i = 0; i < x.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" activePTab", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " activePTab";
    }

    function voteWeather(evt, tabName) {
        var i, x, tablinks;
        x = document.getElementsByClassName("weekday");
        for (i = 0; i < x.length; i++) {
            x[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablink");
        for (i = 0; i < x.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" activeVote", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " activeVote";
    }

    window.addEventListener('closeModal', event => {
        $(".modal-backdrop").removeClass("show");
        $("#modalForm").hide();
    })

    window.addEventListener('openModal', event => {
        $("#modalForm").modal('show');
    })


    /* Post form submit */

    $('#post_form').submit(function(e) {
        e.preventDefault();
        var description = $('#description').val();
        var token = $("input[name='_token']").val();

        var formData = new FormData(this);
        let TotalImages = $('#file')[0].files.length; //Total Images
        let images = $('#file')[0];


        $('.modalPostButton').val('Processing..…');

        $('#modalForm').modal({
            show: true,
            keyboard: false,
            backdrop: 'static'
        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $("input[name='_token']").val()
            }
        });
        // return false;
        $.ajax({
            method: "post",
            url: "{{url('user/create_post_web')}}", // need to create this route
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(data) {
                console.log(data);
                $('#modalForm').modal('hide');
                $("#post_form")[0].reset();
                toastr.success(
                    'Post added!', {
                        timeOut: 2500,
                        fadeOut: 2500,
                        onHidden: function() {
                            window.location.href = "https://weatherdemocracy.com/user/profile";
                        }
                    }
                );
                window.location.href = "https://weatherdemocracy.com/user/profile";
                // location.reload();
            },
            error: function(data, statusText, xhr) {
                console.log(data.responseJSON.message);
                $('.description').html('');
                $('.post_image').html('');
                $('.modalPostButton').val('Post');

                Object.keys(data.responseJSON.message).forEach(function(key) {
                    $("." + key).html(data.responseJSON.message[key]);

                    //Object.keys(data.responseJSON.message[key]).forEach(function(key,val) {
                    ///$("." + key).html(data.responseJSON.message[key]);

                    $(".post_image").html(data.responseJSON.message[key][0]);
                    //});
                });



                // toastr.error("Please fill requierd fileds....!");
            }
        });
    });


    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#blah').css({
                    "display": "block"
                });
                $('.close').css({
                    "display": "block"
                });
                $('#chatmessage').prop('readonly', true);
                $('#img_upload').val(1);

                $('#blah').attr('src', e.target.result);
            };

            reader.readAsDataURL(input.files[0]);
        }
    }

    if (navigator.geolocation) {
        var APP_URL = {!!json_encode(url('/')) !!}
        navigator.geolocation.getCurrentPosition(function(position) {
            console.log(position.coords.latitude);
            console.log(position.coords.longitude);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: APP_URL + "/user/weeky-forcast",
                data: {
                    lat: position.coords.latitude,
                    long: position.coords.longitude
                },
                success: function(data) {
                    // console.log(data.data.DailyForecasts);
                    var html = '';

                    $.each(data.data.DailyForecasts, function(index, value) {
                        var utcSeconds = value.EpochDate;
                        var date = new Date(utcSeconds * 1000);
                        var resultFormat = date.toISOString().split('T')[0]
                        // console.log( index + ": " + value.EpochDate );
                        // console.log("resultFormat---------------",value.Temperature.Maximum);

                        if (resultFormat <= data.lastdate) {
                            html += '<div class="weekdayTempShowWrap"><div class="WeekDateWrap"><span>' + new Date(resultFormat).toLocaleString("en", {
                                weekday: "long"
                            }) + '</span><span>' + resultFormat + '</span></div>';

                            html += '<div class="weather_type_wrap"><div class="tempFarWrap"><span>' + value.Temperature.Maximum.Value + '<sup>o</sup></span><span>/' + value.Temperature.Minimum.Value + '<sup>o</sup></span></div></div>';

                            html += ' <div class="weatherTextDetailWrap"><span>' + value.Day.IconPhrase + '</span></div></div>';
                        }
                    });

                    $('.weatherDisplayWrap').html(html);
                }
            });
        });
    }

    if (navigator.geolocation) {
        var APP_URL = {!!json_encode(url('/')) !!}
        navigator.geolocation.getCurrentPosition(function(position) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: APP_URL + "/latlong",
                data: {
                    lat: position.coords.latitude,
                    long: position.coords.longitude
                },
                success: function(data) {
                    $("#weathertemp").html(data);
                }
            });
        });
    }


    const beamsClient = new PusherPushNotifications.Client({
        instanceId: '66689808-0361-41b6-820b-b3b20541cec3',
    });

/*     beamsClient.clearDeviceInterests()
        .then(() => console.log('Device interests have been cleared'))
        .catch(e => console.error('Could not clear device interests', e));

    beamsClient.start()
        .then(() => beamsClient.addDeviceInterest('hello_' + my_id))
        .then(() => beamsClient.getDeviceInterests())
        .then((interests) => console.log("Current interests:", interests))
        .then(() => console.log('Successfully registered and subscribed!!!!!!!!!!!!!!!!!!!!!!!!!!!'))
        .catch(console.error); */

    /* beamsTokenProvider = new PusherPushNotifications.TokenProvider({
        url: "{{url('user/pusher/beams-auth')}}",
        queryParams: {
            someQueryParam: my_id, // URL query params your auth endpoint needs
        },
        headers: {
            someHeader: "Accept: application/json", // Headers your auth endpoint needs
        },
    });
    console.log("my_id--------",my_id);

    console.log("beamsTokenProvider--------",beamsTokenProvider);


    beamsClient
        .start()
        .then(() => beamsClient.setUserId(my_id, beamsTokenProvider))
        .then(() => console.log('User ID has been set'))
        .catch(console.error); */

    /* beamsClient
        .start()
        .then((beamsClient) => beamsClient.getDeviceId())
        .then((deviceId) =>
            console.log("Successfully registered with Beams. Device ID:", deviceId)
        )
        .then(() => beamsClient.addDeviceInterest("hello"))
        .then(() => beamsClient.getDeviceInterests())
        .then((interests) => console.log("Current interests:", interests))
        .catch(console.error);

    /* beamsClient.getUserId()
      .then(userId => {
        console.log("userId---------",userId) // Will log the current user id
      })
      .catch(e => console.error('Could not get user id', e)); */
    /*beamsTokenProvider = new PusherPushNotifications.TokenProvider({
        url: "{{url('user/pusher/beams-auth')}}",
    });
    console.log(my_id);
    beamsClient
        .start()
        .then(() => beamsClient.setUserId(my_id, beamsTokenProvider))
        .then(() => console.log('User ID has been set'))
        .catch(console.error); */


    /* 
    beamsClient
      .getUserId()
      .then((userId) => {
        console.log(userId);
        console.log(typeof userId);
        console.log(my_id);
        console.log(typeof my_id);
        // Check if the Beams user matches the user that is currently logged in
        if (userId !== my_id) {
          // Unregister for notifications
          return beamsClient.stop();
        }
      })
      .catch(console.error); */

    function redirect_noti(noti_id) {
        var APP_URL = {!!json_encode(url('/')) !!}
        console.log("noti_id---", noti_id);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url: APP_URL + "/user/noti_redirect",
            data: {
                noti_id: noti_id,
            },
            success: function(data) {
                console.log("redirect_noti", data);

                if (data.noti_type == 7) {
                    window.location.href = data.redirect_url;
                }
            }
        });
    }


    $(".reqAccept").click(function(e) {
        e.preventDefault();
        var notiId = $(this).attr('data-id');
        console.log(notiId);
        // return false;
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url: APP_URL + "/user/request-accept",
            data: {
                noti_id: notiId,
            },
            success: function(data) {
                console.log("request data", data);

                if (data.success == true) {
                    toastr.success(data.message);

                    setTimeout(() => {
                        location.reload();
                    }, 2500);
                } else {
                    toastr.error(data.message);
                }
            }
        });
    })


    $(".reqReject").click(function(e) {
        e.preventDefault();
        var notiId = $(this).attr('data-id');
        console.log(notiId);
        // return false;
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url: APP_URL + "/user/request-reject",
            data: {
                noti_id: notiId,
            },
            success: function(data) {
                console.log("request data", data);

                if (data.success == true) {
                    toastr.warning(data.message);

                    setTimeout(() => {
                        location.reload();
                    }, 2500);
                } else {
                    toastr.error(data.message);
                }
                location.reload();
            }
        });
    })

    $('.post_delete').click(function(e) {
        e.preventDefault()
        // alert("Hello");
        var postId = $(this).attr('data-postid');
        console.log(postId);
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        type: "POST",
                        url: APP_URL + "/post-delete",
                        data: {_post_id: postId},
                        dataType: 'json',
                        success:function(result){
                            if (result.success == true) {
                                /* $.toast({
                                    heading: 'Success',
                                    text: 'Post successfully deleted!.',
                                    showHideTransition: 'slide',
                                    icon: 'success',
                                    position: 'top-right',
                                }); */

                                toastr.success('Post successfully deleted!.');

                                setTimeout(() => {
                                    location.reload();
                                }, 2500);
                            } else {
                                Swal.fire({
                                    text: result.message,
                                    allowOutsideClick: false,
                                    icon: "warning"
                                });
                            }
                        },
                        error: function (request, status, error) {
                            console.log(status);
                            console.log(error);
                        }
                    });
            }
        })
    })

    // $(".imageBox").fancybox({});

    $(document).on('click', '.imageBox', function(e) {
        console.log('data-fancybox');
        var dataFancy = $(this).attr('data-fancybox');
        $('[data-fancybox="' + dataFancy + '"]').fancybox();
    })
</script>
</body>

</html>