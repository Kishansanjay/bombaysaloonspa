<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Bombay Salon - WAXING CONSENT FORM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link href="{{ asset('panel/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('panel/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box">
                    <div class="row">
                        <div class="col-md-2"></div>

                        <div class="col-md-8">
                            <div class="row">

                                <div class="card-box">
                                    <img src="https://www.bombaysalonspa.com/website/images/logo.png" alt=""
                                        style=" height: 90px;" loading="lazy">
                                    <h4 class="header-title m-t-0" style="font-size: 20px;font-weight: 700;">WAXING
                                        CONSENT FORM</h4>
                                    <br>
                                    <form role="form" class="parsley-examples" id="form">
                                        <div class="form-group row">
                                            <div class="col-6">
                                                <input type="email" required parsley-type="text" class="form-control"
                                                     placeholder="Full Name" value="{{ $consentData['name'] ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <input type="email" required parsley-type="date" class="form-control"
                                                     placeholder="01-25-2021" value="{{ $consentData['date'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-6">
                                                <input  type="number" placeholder="Enter Contact Number"
                                                    required class="form-control" value="{{ $consentData['contact'] ?? '' }}">
                                            </div>
                                            <div class="col-6">
                                                <input  type="email" placeholder="Email id" required
                                                    class="form-control" value="{{ $consentData['email'] ?? '' }}">
                                            </div>
                                        </div>

                                        <div class=" ">
                                            <table class="table table-bordered table-centered mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>CONSENT FORM</th>
                                                        <th>Yes</th>
                                                        <th>No</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="3">I <input type="text"  name="fname"
                                                                placeholder="Name" value="{{ $consentData['name2'] ?? '' }}"> give consent to the service provider
                                                            at The Treatment Room to perform the following wax services:
                                                        </td>
                                                        {{-- <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck2">
                                                                <label class="custom-control-label"
                                                                    for="customCheck2">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck3">
                                                                <label class="custom-control-label"
                                                                    for="customCheck3">&nbsp;</label>
                                                            </div>
                                                        </td> --}}
                                                    </tr>
                                                    <tr>
                                                        <td>I have not used a scrub, Retin-A, Retinol OTC, take home
                                                            micro-dermabrasion, glycolic peels, other peels, exfoliated
                                                            or tanned in the last 72 hours.</td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck4" {{ $consentData['consentChecks'][0] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck4">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck5" {{ !$consentData['consentChecks'][0] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck5">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td>I have been off of Accutane for at least twelve (12) months
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck6" {{ $consentData['consentChecks'][1] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck6">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck7" {{ !$consentData['consentChecks'][1] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck7">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td>Some possible side effects include redness, swelling and
                                                            pimples, but these are temporary and generally fade within
                                                            72 hours.</td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck8" {{ $consentData['consentChecks'][2] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck8">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck9" {{ !$consentData['consentChecks'][2] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck9">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td>For Brazilian and/or bikini waxing, I will notify my service
                                                            provider if I am on my menstrual cycle.</td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck10" {{ $consentData['consentChecks'][3] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck10">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck11" {{ !$consentData['consentChecks'][3] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck11">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td> I do not have any open skin lesions or active herpes
                                                            outbreak (cold sore or genital).</td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck12" {{ $consentData['consentChecks'][4] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck12">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck13" {{ !$consentData['consentChecks'][4] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck13">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td>I understand that with treatment certain risks are involved
                                                            and that any complications or side effects from known or
                                                            unknown causes could occur. I freely assume these risks.
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck14" {{ $consentData['consentChecks'][5] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck14">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck15" {{ !$consentData['consentChecks'][5] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck15">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td>I agree to adhere to all safety post care including: no
                                                            peels, tanning or wet room services; no swimming/spas/hot
                                                            tubs for 72 hours after waxing; and all home skin care
                                                            protocols as recommended by my service provider</td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck16"{{ $consentData['consentChecks'][6] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck16">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck17" {{ !$consentData['consentChecks'][6] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck17">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td>I am over 18 years of age or I have parental consent
                                                            co-signed below.</td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck18" {{ $consentData['consentChecks'][7] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck18">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck19" {{ !$consentData['consentChecks'][7] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck19">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td>I will call to inform my service provider of any
                                                            complications or concerns I may have as soon as they occur.
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck20" {{ $consentData['consentChecks'][8] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck20">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck21" {{ !$consentData['consentChecks'][8] ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheck21">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                    {{-- <tr>
                                                        <td>I will call to inform my service provider of any
                                                            complications or concerns I may have as soon as they occur.
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck21">
                                                                <label class="custom-control-label"
                                                                    for="customCheck21">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheck23">
                                                                <label class="custom-control-label"
                                                                    for="customCheck23">&nbsp;</label>
                                                            </div>
                                                        </td>

                                                    </tr> --}}
                                                </tbody>
                                            </table><br>
                                            {{-- <p class="text-muted font-14 m-b-20"
                                                style="font-size: 18px;font-weight: 700;">
                                                Parsley is a javascript form validation library. It helps you provide
                                                your users with feedback on their form submission before sending it to
                                                your server.
                                            </p> --}}
                                            <p class="text-muted font-14 m-b-20"
                                                style="font-size: 18px;font-weight: 700;">
                                                I agree and Confirm that my age is below 18 Year
                                            </p>

                                            <div class="">
                                                <table class="table table-bordered table-centered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <div class="form-group row">
                                                                <div class="col-3">
                                                                    <input type="email" required parsley-type="text"
                                                                        class="form-control" 
                                                                        placeholder="Client Signature" value="{{ $consentData['client_signature'] ?? '' }}">
                                                                </div>
                                                                <div class="col-3">
                                                                    <input type="email" required parsley-type="text"
                                                                        class="form-control" 
                                                                        placeholder="Guardian Signature" value="{{ $consentData['guard_sign'] ?? '' }}">
                                                                </div>
                                                                <div class="col-3">
                                                                    <input type="text" required parsley-type="date"
                                                                        class="form-control" 
                                                                        placeholder="01-25-2021" value="{{ $consentData['date2'] ?? '' }}">
                                                                </div>
                                                            </div>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p class="text-muted font-14 m-b-20"
                                                    style="font-size: 18px;font-weight: 700;">
                                                <div class="custom-control custom-checkbox form-checked">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="invalidCheck" required checked>
                                                    <label class="custom-control-label" for="invalidCheck">I Agree to
                                                        the Salon <a href="#"> Terms and Conditions</a></label>
                                                </div>
                                                </p>
                                                <br>

                                            </div>

                                        </div>
                                        <br>
                                        {{-- <div class="form-group row">
                                            <div class="col-8 offset-4">
                                                <button type="button" class="btn btn-primary waves-effect waves-light"
                                                    onclick="window.print()"><i class="fa fa-print"
                                                        aria-hidden="true"></i>Print</button>
                                                <button type="reset" class="btn btn-secondary waves-effect m-l-5">
                                                    Cancel
                                                </button>
                                            </div>
                                        </div> --}}
                                    </form>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="rightbar-overlay"></div>
    <script>
        const form = document.getElementById('form');
        const excludedElements = ['button', 'reset'];
        // iterate to all elements and mark as readonly
        Array.from(form.elements).forEach((input) => {
            if(excludedElements.indexOf(input.type) === -1){
                input.setAttribute('disabled', true);
            }
        });

        window.print();
    </script>
    <script src="{{ asset('panel/assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('panel/assets/js/app.min.js') }}"></script>
    

</body>

</html>
