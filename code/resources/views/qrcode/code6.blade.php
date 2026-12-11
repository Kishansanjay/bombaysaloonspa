<!DOCTYPE html>
<html>
<head>
    <title>Demo page</title>
    <style>
        .QrCodeClass{
            text-align:center;
            margin-top:150px;
        }
        canvas{
            width:400px;
            height:400px;
        }
    </style>
</head>
<body>
<p>
    <!--TODO make a nice looking pure client qrcode generator
    even allow download of the image-->
</p>

<div id="output" class="QrCodeClass"></div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.2/jquery.min.js"></script>
<script type="text/javascript" src="{{asset('website/js/jquery.qrcode.min.js')}}"></script>
<script>
    var random = (Math.round(Math.random() * 1000000000000 )).toString();
    DBQRCodeUpdate(random);
    setInterval(function(){
        $('#output').html('');
        var random = (Math.round(Math.random() * 1000000000000 )).toString();
        DBQRCodeUpdate(random);
    },1000*60);

    function DBQRCodeUpdate(random){ //alert();
        $.post('{{route('Qr.code')}}', {qrcode:random, store:'store6', _token:'{{ csrf_token() }}'}, function(data) {
            if(data['status']){
                QRCodeGenarator(random);
            }else{
            }
        });
    }

    function QRCodeGenarator(r){
        jQuery(function(){
            jQuery('#output').qrcode(r);
            //jQuery('#output').append("<br>"+r);
        })
    }
</script>

</body>
</html>
