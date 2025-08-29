</div>
</div>
@livewireScripts
<script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
<script src="{{ url('assets/front_end/assets/js/tippy.all.min.js') }}"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
</script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-fQybjgWLrvvRgtW6bFlB7jaZrFsaBXjsOMm/tB9LTS58ONXgqbR9W8oWht/amnpF" crossorigin="anonymous">
</script>
<!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
</script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
</script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ url('assets/front_end/assets/js/uikit.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/simplebar.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/custom.js') }}"></script>
{{-- Pusher config --}}
<script src="https://js.pusher.com/5.0/pusher.min.js"></script>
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

    function profileTab(evt, tabName) {
        var i, x, tablinks;
        x = document.getElementsByClassName("ProfileMenuTab");
        for (i = 0; i < x.length; i++) {
            x[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablink");
        for (i = 0; i < x.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" activeProfTab", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " activeProfTab";
    }


    var receiver_id = '';
    var my_id = "{{ Auth::id() }}";
    $(document).ready(function() {
        // ajax setup form csrf token


        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
            cluster: 'ap2',
            forceTLS: true
        });

        var channel = pusher.subscribe('my-channel');
        // channel.whisper('typing', (e) => {
        //     console.log(e.from);
        // });

        // channel.bind('userIsTypingEvent', function(data) {
        //     if (my_id == data.from) {
        //         $('#user-is-typing').html(data.from + 'is typing...');
        //     } else {
        //         alert('ssssssss');
        //     }
        // });

        channel.bind('my-event', function(data) {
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
                    $('#messages').html(data);
                    scrollToBottomFunc();
                }
            });
        });

        var count = 0;

        $(document).on('keyup', '#input-text input', function(e) {
            var message = $(this).val();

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
            } else {

                $('#member').click(function() {
                    // var count = $(this).val().length;

                    var messagecount = $('#chatmessage').val(); //$(this).val();
                    if (message != '' && receiver_id != '') {
                        count = count + 1;
                        if (messagecount.length == count) {
                            // $(this).val(''); // while pressed enter text box will be empty
                            // message = '';
                            var message = $('#chatmessage').val(); //$(this).val();

                            var datastr = "receiver_id=" + receiver_id + "&message=" + message;
                            $.ajax({
                                type: "post",
                                url: "messagechat", // need to create this post route
                                data: datastr,
                                cache: false,
                                success: function(data) {
                                    // e.abort();

                                },
                                error: function(jqXHR, status, err) {},
                                complete: function() {
                                    scrollToBottomFunc();
                                }
                            })
                        }
                    }
                });

            }
        });

        $(document).on('click', '.challegeByFrndWrap', function(e) {
            e.preventDefault();
            //var formData = $('#challengeVote').serialize();
            console.log("formData----------------", "formData");
            var city = $(this).attr('data-city');
            var challengeId = $(this).attr('data-id');

            console.log("city-----", city, "--------id", challengeId);
            $('#city').val(city);
            $('#challenge_id').val(challengeId);

            $('#myChallengeModal').modal('show');
        });

        $(document).on('click', '.challegeByMeWrap', function(e) {
            e.preventDefault();
            var challengeId = $(this).attr('data-id');

            console.log("challengeId ------>", challengeId);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "post",
                url: "challenge-vote-details",
                data: {
                    challengeId: challengeId
                },
                success: function(data, textStatus, xhr) {
                    console.log("data_votes--------->>>>", data.data);
                    console.log(data.data.compititor.name)
                    temp_value = data.data.vote_temp_value
                    precipitation_name = data.data.precipitation.precipitation_name
                    city = data.data.city
                    is_temp = (data.data.is_temp == 0) ? 'low' : 'high'
                    vote_date = data.data.vote_date

                    temp_value_comp = data.data.vote_temp_value_by_competitor
                    if (data.data.precipitation_compititor != null) {
                        precipitation_name_comp = data.data.precipitation_compititor
                            .precipitation_name
                    } else {
                        precipitation_name_comp = '-';
                    }
                    city_comp = data.data.city
                    is_temp_comp = (data.data.is_temp_by_competitor == 0) ? 'low' : 'high'

                    $('.temp_value').text(temp_value);
                    $('.is_temp').text(is_temp);
                    $('.is_temp_comp').text(is_temp_comp);
                    $('#name_pre').text(data.data.compititor.name);
                    $('.temp_value_comp').text(temp_value_comp);
                    $('.precipitation_name').text(precipitation_name);
                    $('.precipitation_name_comp').text(precipitation_name_comp);
                    $('.city').text(city);
                    $('.vote_date').text(vote_date);

                    // console.log("xhr--------->>>>",xhr.status);
                },
                error: function(jqXHR, status, err) {
                    console.log("err--------->>>>", err);
                },

            })

            $('#myChallengeModalDetails').modal('show');
        });

        $(document).on('submit', '#challengeVote', function(e) {
            e.preventDefault();
            var formData = $('#challengeVote').serialize();
            console.log("formData----------------", formData);
            // return false;

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "post",
                url: "challenge-accept",
                data: formData,
                // cache: false,
                // enctype: 'multipart/form-data',
                // processData: false,  // Important!
                // contentType: false,
                success: function(data, textStatus, xhr) {
                    console.log("dataiiii--------->>>>", data);
                    console.log("xhr--------->>>>", xhr.status);
                    // return false;
                    if (data.success == true) {
                        if (xhr.status == 200) {
                            toastr.success(
                                'Challenge submitted successfully!!!',
                            );
                        }
                        if (xhr.status == 202) {
                            toastr.warning(
                                'Already challenge accepted!!!',
                            );
                        }

                        setTimeout(() => {
                            location.reload();
                        }, 2500);
                    }

                    if (data.error == true) {
                        toastr.error(
                            data.message,
                        );
                    }
                },
                error: function(jqXHR, status, err) {
                    //error: function(data, statusText, xhr) {
                    console.log("err--------->>>>", err);
                },

            })
        })
    });



    // make a function to scroll down auto
    function scrollToBottomFunc() {
        $('.message-wrapper').animate({
            // scrollTop: $('.message-wrapper').get(0).scrollHeight
            scrollTop: $('.message-wrapper').scrollTop()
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
            url: "{{ url('user/create_post_web') }}", // need to create this route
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
                        /* onHidden: function() {
                            window.location.reload();
                        } */
                    }
                );
                location.reload();
            },
            error: function(data, statusText, xhr) {
                console.log(data.responseJSON.message);
                $('.description').html('');
                $('.post_image').html('');
                $('.modalPostButton').val('Post');
                Object.keys(data.responseJSON.message).forEach(function(key) {
                    $("." + key).html(data.responseJSON.message[key]);
                });
            }
        });
    });

    jQuery(function($) {
        $(window).on("load", function() {
            var valclass = document.getElementsByClassName('.alert-success')[0];

            if (valclass != undefined) {
                $('.alert-success').fadeIn().delay(8000).fadeOut();
            }
        });
    });
    /* $(window).load(function(){
        var valclass = document.getElementsByClassName('.alert-success')[0];
        console.log(">>>>>>>>>>>>>>>>",valclass);
    }); */



    $('.profile_setting').change(function() {
        var mode = $(this).prop('checked');
        console.log("kjdsadhabvdsad",mode);
        // // submit the form 
        // $(#myForm).ajaxSubmit(); 
        // // return false to prevent normal browser submit and page navigation 
        // return false; 

        if(mode == true){
            mode = 1;
        }else{
            mode = 2;
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $("input[name='_token']").val()
            }
        });

        $.ajax({
            method: "post",
            url: "{{ url('user/public-private-option') }}", // need to create this route
            data: {'toggle':mode},
            dataType: 'json',
            success: function(data) {
                console.log("-------------------data",data);
                if(data.success == true){
                    toastr.success(
                        'Profile updated!', {
                            timeOut: 2500,
                            fadeOut: 2500,
                            /* onHidden: function() {
                                window.location.reload();
                            } */
                        }
                    );
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 2500);
                }
            }
        });
    });
</script>
</body>

</html>
