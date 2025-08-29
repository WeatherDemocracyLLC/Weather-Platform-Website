</div>

</div>

@livewireScripts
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
</script>

<script src="{{ url('assets/front_end/assets/js/tippy.all.min.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/uikit.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/simplebar.js') }}"></script>
<script src="{{ url('assets/front_end/assets/js/custom.js') }}"></script>
{{-- Pusher config --}}
<script src="https://js.pusher.com/5.0/pusher.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>


<script>
    var receiver_id = '';
    var my_id = "{{ Auth::id() }}";
    $(document).ready(function() {
        // ajax setup form csrf token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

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
            // $P$BJKdq7V2MU6eKqcdmayOkjbTPHaUPw/

        });

        // $(document).ready(function() {
        //     $('#member').click(function() {
        //         if (message != '' && receiver_id != '') {
        //             // $(this).val(''); // while pressed enter text box will be empty

        //             // var message = $('#chatmessage').val(); //$(this).val();

        //             var datastr = "receiver_id=" + receiver_id + "&message=" + message;
        //             $.ajax({
        //                 type: "post",
        //                 url: "messagechat", // need to create this post route
        //                 data: datastr,
        //                 cache: false,
        //                 success: function(data) {

        //                 },
        //                 error: function(jqXHR, status, err) {},
        //                 complete: function() {
        //                     scrollToBottomFunc();
        //                 }
        //             })
        //         }
        //     });
        // });


    });

    // make a function to scroll down auto
    function scrollToBottomFunc() {
        $('.message-wrapper').animate({
            // scrollTop: $('.message-wrapper').get(0).scrollHeight
            scrollTop: $('.message-wrapper').scrollTop()
        }, 50);
    }
</script>

</body>

</html>
