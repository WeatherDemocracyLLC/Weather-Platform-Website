@extends('layouts/meterologists')
@section('pagetitle')
Messages
@stop
@section('content')
<!-- Middle Section Start -->
<style>
    span#msgBox {
        display: table;
        margin: 0 auto;
        color: grey;
        font-style: oblique;
    }
    
    .converMsgBox {
        word-break: break-all;
    }
    
    
    .userMsg {
        word-break: break-all;
    }

    .userImg img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        max-width: fit-content;
    } 
    </style>
<div class="container m-auto">
    <h1 class="font-semibold lg:mb-6 mb-3 text-2xl"> Messages</h1>
    {{-- <section>
        <div class="chatWrapper">
            <div class="chatLeft">
                @livewire('chat-search')
            </div>
            <div class="chatRight">
                @if ($user->following == 0)
                    <span id="msgBox">Add friends to start a conversation.</span>                  
                @endif
                <div class="chatRight1">
                </div>
                <div class="sendBtnWrapper">
                    <form action="" enctype="multipart/form-data" id="imgform" method="post">
                        <div class="inputFsendBtnWrap">
                            <div class="inputFWrap" id="input-text">
                                <input type="text" placeholder="Type your message..." id="chatmessage" name="message">
                            </div>
                            <div class="attachWrap">
                                <input class="chatUplFile" name="chatfile" type="file" accept=".jpg,.jpeg" onchange="readURL(this);">
                                <input type="hidden" value="" id="img_upload" name="img_upload">
                                <i class="far fa-paperclip"></i>
                            </div>
                            <div class="sendBtnWrap"> <button id="member"> Send </button> </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section> --}}
    <section>
        <div class="chatWrapper">
            <div class="chatLeft">
                @livewire('chat-search')
            </div>
            <div class="chatRight">
                @if ($user->following == 0)
                    <span id="msgBox">Add friends to start a conversation.</span>                  
                @endif
                <div class="chatRight1">
                </div>
                
                <div class="sendBtnWrapper" style="display:none">
                    <form action="" enctype="multipart/form-data" id="imgform" method="post">
                        <div class="inputFsendBtnWrap">
                            <div class="inputFWrap" id="input-text">
                                <input type="text" placeholder="Type your message..." id="chatmessage" name="message" autocomplete="off">
                            </div>
                            <div class="attachWrap">
                                <input class="chatUplFile" name="chatfile" type="file" accept=".jpg,.jpeg" onchange="readURL(this);">
                                <input type="hidden" value="" id="img_upload" name="img_upload">
                                <i class="far fa-paperclip"></i>
                            </div>
                            <div class="sendBtnWrap"> <button id="member"> Send </button> </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection