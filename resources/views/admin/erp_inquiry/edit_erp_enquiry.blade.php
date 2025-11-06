@extends('admin.includes.Template')
@section('content')
<style>
    .hidden {
     display: none;
 }
 .checkbox-color{
    color: #0f548e !important;
}
input[type="checkbox"] {
    accent-color: #0f548e; /* Set the desired color */
}
 </style>
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">Edit Enquiry</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('erp_enquiry.lists') }}">Enquiry</a></li>
                        <li class="breadcrumb-item active">Edit Enquiry</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
        <div id="validate" class="alert alert-danger alert-dismissible fade show" style="display: none;">
            <span id="login_error"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form id="category_form" action="{{ route('erp_enquiry.update', $erp_enquiry->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="form-group col-lg-6">
                                    <label for="name">Customer Type:</label>
                                    <select name="customer_type" id="customer_type" class="form-control form-select">
                                        <option value="">Select Customer Type</option>
                                        @foreach ($customer_type as $customer_type_data)
                                        <option value="{{ $customer_type_data->id }}"
                                            @if ($customer_type_data->id == $erp_enquiry->customer_type) {{ 'selected' }} @endif>
                                    {{$customer_type_data->customer_type}}
                                        </option>
                                    @endforeach
                                    </select>
                                </div>

                                 <div class="form-group col-lg-6">
                                    <label for="name">Service</label>
                                    <select name="service" id="service" class="form-control" onchange="service_change(this.value)">
                                    <option value="">Select Service</option>
                                    @foreach($service_data as $data)
                                        <option value="{{$data->id}}" @if ($data->id == $erp_enquiry->service) selected @endif>
                                            {{$data->servicename}}
                                        </option>
                                    @endforeach
                                </select>

                                    <p class="form-error-text" id="service_error" style="color: red;"></p>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label for="name">Enquiry Date</label>
                                    <input id="enquiry_date" name="enquiry_date" type="text" class="form-control"
                                        value="{{ $erp_enquiry->enquiry_date }}" placeholder="Enter Enquiry Date" />
                                    <p class="form-error-text" id="inquiry_date_error" style="color: red;"></p>
                                </div>
                              
                                <div class="form-group">
                                    <input type="checkbox" id="client_box" name="client_box" onchange="clientvisibility()" value="{{ $erp_enquiry->client_box }}"  @if($erp_enquiry->client_box == 0) checked @endif>
                                    <label for="client_box"><b class="checkbox-color">Client Details:</b></label>
                                    </div>
                                <div id="client_fields" class="hidden">
                                    <div class="row">
                                   <div class="form-group col-lg-6">
                                        <label for="name">Client Name</label>
                                        <input id="client_name" name="client_name" type="text" class="form-control" value="{{$erp_enquiry->client_name}}"
                                        placeholder="Enter Client Name" />
                                        <p class="form-error-text" id="client_name_error" style="color: red;"></p>
                                    </div>   
                                    
                                    <div class="form-group col-lg-6">
                                        <label for="name">Client Email</label>
                                        <input id="client_email" name="client_email" type="email" class="form-control" value="{{$erp_enquiry->client_email}}"
                                        placeholder="Enter Client Email" />
                                        <p class="form-error-text" id="client_email_error" style="color: red;"></p>
                                    </div>  

                                    <div class="form-group col-lg-6">
                                        <label for="name">Client Mobile</label>
                                        <input id="client_mobile" name="client_mobile" type="text" class="form-control"  value="{{$erp_enquiry->client_mobile}}"
                                        placeholder="Enter Client Mobile" />
                                        <p class="form-error-text" id="client_mobile_error" style="color: red;"></p>
                                    </div>    

                                    <div class="form-group col-lg-6">
                                        <label for="name">Contact Person</label>
                                        <input id="contact_person" name="contact_person" type="text" class="form-control " value="{{$erp_enquiry->contact_person}}"
                                        placeholder="Enter Contact Person" />
                                        <p class="form-error-text" id="contact_person_error" style="color: red;"></p>
                                    </div>    

                                    <div class="form-group col-lg-6">
                                        <label for="name">Contact Person Mobile</label>
                                        <input id="contact_person_mobile" name="contact_person_mobile" type="text" class="form-control " value="{{$erp_enquiry->contact_person_mobile}}"
                                        placeholder="Enter Contact Person Mobile" />
                                        <p class="form-error-text" id="contact_person_mobile_error" style="color: red;"></p>
                                    </div> 

                                    <div class="form-group col-lg-12">
                                        <label for="name">Address:</label>
                                        <textarea name="address" id="address" cols="5" rows="5" class="form-control "
                                            placeholder="Enter Address">{{$erp_enquiry->address}}</textarea>
                                    </div>
                                   
                                </div>
                            </div>
                            
                        <div class="form-group" id="origin_desti_move_div" style="display:none;">
                                    <input type="checkbox" id="origin_desti_move" name="origin_desti_move" onchange="originmovevisibility()" value="{{ $erp_enquiry->origin_desti_move }}"  @if($erp_enquiry->origin_desti_move == 0) checked @endif>
                                        <label for="origin_desti_move"><b class="checkbox-color">Move Details:</b></label>
                                    </div>
                                    <div id="origin_desti_move_fields" class="hidden">
                                    <div class="row">
                                          <div class="form-group col-lg-6">
                                            <label for="name">Description of Goods</label>
                                            <input id="desc_of_goods" name="desc_of_goods" type="text" class="form-control " value="{{ $erp_enquiry->desc_of_goods }}"
                                            placeholder="Enter Description of Goods" />
                                            <p class="form-error-text" id="desc_of_goods_error" style="color: red;"></p>
                                        </div> 
                                        <div class="form-group col-lg-6">
                                            <label for="name">Service Required</label>
                                            <input id="service_required" name="service_required" type="text" class="form-control " value="{{ $erp_enquiry->service_required }}"
                                            placeholder="Enter Service Required" />
                                            <p class="form-error-text" id="service_required_error" style="color: red;"></p>
                                        </div> 
                                        <div class="form-group col-lg-6">
                                            <label for="name">Mode of Transport</label>
                                            <input id="mode_of_transport" name="mode_of_transport" type="text" class="form-control " value="{{ $erp_enquiry->mode_of_transport }}"
                                            placeholder="Enter Mode of Transport" />
                                            <p class="form-error-text" id="mode_of_transport_error" style="color: red;"></p>
                                        </div> 
                                        <div class="form-group col-lg-6">
                                            <label for="name">Estimated Volume (CBM)</label>
                                            <input id="estimated_volume" name="estimated_volume" type="text" class="form-control " value="{{ $erp_enquiry->estimated_volume }}"
                                            placeholder="Enter Estimated Volume (CBM)" />
                                            <p class="form-error-text" id="estimated_volume_error" style="color: red;"></p>
                                        </div> 
                                        <div class="col-lg-6"><b>Origin:/Pick up</b>
                                            <div class="form-group ">
                                                <label for="name">Address:</label>
                                                <input id="origin_add" name="origin_add" type="text" class="form-control "
                                                    placeholder="Enter Origin Address" value="{{$erp_enquiry->origin_add}}"/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Country:</label>
                                                <select name="origin_country" id="origin_country" class="form-select form-control " />
                                                <option value="">Select Country</option>
                                                @foreach ($country_data as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $erp_enquiry->origin_country ? 'selected' : '' }}>
                                                    {{ $country->country }}</option>
                                                 @endforeach
                                            </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">State:</label>
                                                <input id="origin_state" name="origin_state" type="text" class="form-control "
                                                placeholder="Enter Origin State" value="{{$erp_enquiry->origin_state}}" />
                                            </div>
                                            <div class="form-group">
                                                <label for="name">City:</label>
                                                <input id="origin_city" name="origin_city" type="text" class="form-control "
                                                placeholder="Enter Origin City" value="{{$erp_enquiry->origin_city}}" />
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Location:</label>
                                                <input id="origin_location" name="origin_location" type="text" class="form-control "
                                                placeholder="Enter Origin Location" value="{{$erp_enquiry->origin_location}}" />
                                            </div>
                                            <div class="form-group">
                                                <label for="name">ZIP/POST Code:</label>
                                                <input id="origin_zip_post" name="origin_zip_post" type="text" class="form-control "
                                                placeholder="Enter Origin ZIP/POST Code"  value="{{$erp_enquiry->origin_zip_post}}" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6"><b>Destination:/Delivery</b>
                                            <div class="form-group">
                                                <label for="name">Address:</label>
                                                <input id="desti_add" name="desti_add" type="text" class="form-control "
                                                placeholder="Enter Destination Address" value="{{$erp_enquiry->desti_add}}"/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Country:</label>
                                                <select name="desti_country" id="desti_country" class="form-select form-control " />
                                                <option value="">Select Country</option>
                                                @foreach ($country_data as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $erp_enquiry->desti_country ? 'selected' : '' }}>
                                                    {{ $country->country }}</option>
                                            @endforeach
                                            </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">State:</label>
                                                <input id="desti_state" name="desti_state" type="text" class="form-control "
                                                placeholder="Enter Destination State" value="{{$erp_enquiry->desti_state}}" />
                                            </div>
                                            <div class="form-group">
                                                <label for="name">City:</label>
                                                <input id="desti_city" name="desti_city" type="text" class="form-control "
                                                placeholder="Enter Destination City" value="{{$erp_enquiry->desti_city}}" />
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Location:</label>
                                                <input id="desti_location" name="desti_location" type="text" class="form-control "
                                                placeholder="Enter Destination Location" value="{{$erp_enquiry->desti_location}}"/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">ZIP/POST Code:</label>
                                                <input id="desti_zip_post" name="desti_zip_post" type="text" class="form-control "
                                                placeholder="Enter Destination ZIP/POST Code" value="{{$erp_enquiry->desti_zip_post}}"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <div class="form-group">
                                        <input type="checkbox" id="general_info_details" name="general_info_details" onchange="general_infovisibility()" value="{{$erp_enquiry->general_info_details}}" @if($erp_enquiry->general_info_details == 0) checked @endif>
                                            <label for="general_info_details"><b class="checkbox-color">General Information:</b></label>
                                        </div>
                                        <div id="general_info_fields" class="hidden">
                                        <div class="row">
                                            <div class="form-group col-lg-6">
                                                <label for="name">Source of Contact:</label>
                                                <select name="sourcelead_id" id="sourcelead_id" class="form-control form-select ">
                                                    <option value=""> Select Source leads</option>
                                                    @foreach ($sourcelead_data as $sourcelead)
                                                        <option value="{{ $sourcelead->id }}"
                                                            @if ($sourcelead->id == $erp_enquiry->sourcelead_id) {{ 'selected' }} @endif>
                                                            {{ $sourcelead->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <p class="form-error-text" id="sourcelead_id_error"
                                                    style="color: red; margin-top: 10px;"></p>
                                            </div>
                                            <div class="form-group col-lg-6">
                                                <label for="name">Enquiry Mode:</label>
                                                <select name="enquiry_mode" id="enquiry_mode" class="form-control form-select ">
                                                    <option value="">Select Enquiry Mode</option>
                                                    @foreach($enquiry_mode_data as $data)
                                                    <option value="{{$data->id}}" @if($data->id == $erp_enquiry->enquiry_mode){{'selected'}} @endif>
                                                    {{$data->enquiry_mode}}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-6">
                                                <label for="name">Status:</label>
                                                <select name="status_id" id="status_id" class="form-control form-select " onchange="status(this.value)">
                                                    <option value="">Select Status</option>
                                                    <option value="0" {{ $erp_enquiry->status_id == '0' ? 'selected' : '' }}>Active</option>
                                                    <option value="1" {{ $erp_enquiry->status_id == '1' ? 'selected' : '' }}>Completed</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-lg-6">
                                                <label for="name">Assgin To:</label>
                                                <select name="salesperson_id" id="salesperson_id" class="form-control form-select ">
                                                <option value="">Assign To</option>
                                                @foreach($salesperson_data as $salesperson)
                                                <option value="{{ $salesperson->id }}" @if($salesperson->id == $erp_enquiry->salesperson_id){{'selected'}} @endif>{{ $salesperson->name }}</option>
                                                @endforeach
                                                </select>
                                            </div>

                                             <div class="form-group col-lg-12">
                                            <label for="name">Notes</label>
                                            <textarea class="form-control" id="notes" name="notes" placeholder="Enter Notes" >{{ $erp_enquiry->notes }}</textarea>
                                            </div> 
                                            
                                        </div>
                                        </div>
                                        @php
                                            $inquiryDate = '';
                                            if (!empty($erp_enquiry->enquiry_date) && $erp_enquiry->enquiry_date != '1970-01-01') {
                                                $inquiryDate = $erp_enquiry->enquiry_date;
                                            } else {
                                                $inquiryDate = '';
                                            }
                                        @endphp
                                <div class="text-end mt-4">
                                    <a class="btn btn-primary" href="{{ route('erp_enquiry.lists') }}"> Cancel</a>
                                    <button class="btn btn-primary mb-1" type="button" disabled id="spinner_button"
                                        style="display: none;">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        Loading...
                                    </button>
                                    <button type="button" class="btn btn-primary"
                                        onclick="javascript:category_validation()" id="submit_button">Submit</button>
                                    <!-- <input type="submit" name="submit" value="Submit" class="btn btn-primary"> -->
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('footer_js')
<script src="https://cdn.ckeditor.com/ckeditor5/35.4.0/classic/ckeditor.js"></script>

    <script>
        ClassicEditor

            .create(document.querySelector('#notes'))

            .catch(error => {

                console.error(error);

            });
    </script>
<script>

    $(document).ready(function () {
        service_change($('#service').val());
    });
    function service_change(value){

        if(value == 30){
            $('#origin_desti_move_div').show();
        }else{
            $('#origin_desti_move_div').hide();
        }
    }


    function clientvisibility() {
     const checkbox = document.getElementById('client_box');
     const container = document.getElementById('client_fields');
     if (checkbox.checked ) {
         container.classList.remove('hidden');
     } else {
         container.classList.add('hidden');
     }
    }
   
    function originmovevisibility() {
            const checkbox = document.getElementById('origin_desti_move');
            const container = document.getElementById('origin_desti_move_fields');
            if (checkbox.checked) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }
        function general_infovisibility() {
            const checkbox = document.getElementById('general_info_details');
            const container = document.getElementById('general_info_fields');
            if (checkbox.checked) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }
 window.onload = onload_check;
    function onload_check(){
        @if($erp_enquiry->client_box == 0)
        const container = document.getElementById('client_fields');
            container.classList.remove('hidden');
        @endif
        @if($erp_enquiry->origin_desti_move == 0)
        const container2 = document.getElementById('origin_desti_move_fields');
            container2.classList.remove('hidden');
        @endif
        @if($erp_enquiry->general_info_details == 0)
        const container5 = document.getElementById('general_info_fields');
            container5.classList.remove('hidden');
        @endif

    }

    
 </script>
    <script>
        function category_validation() {
            var customer_type = jQuery("#customer_type").val();
            if (customer_type == '') {
                jQuery('#customer_type_error').html("Please Select Survey Type");
                jQuery('#customer_type_error').show().delay(0).fadeIn('show');
                jQuery('#customer_type_error').show().delay(2000).fadeOut('show');
                $('html, body').animate({
                    scrollTop: $('#customer_type').offset().top - 150
                }, 1000);
                return false;
            }
           /*  var service = jQuery("#service").val();
            if (service == '') {
                jQuery('#service_error').html("Please Select Service");
                jQuery('#service_error').show().delay(0).fadeIn('show');
                jQuery('#service_error').show().delay(2000).fadeOut('show');
                $('html, body').animate({
                    scrollTop: $('#service').offset().top - 150
                }, 1000);
                return false;
            } */
          
            // var enquiry_date = jQuery("#enquiry_date").val();
            // if (enquiry_date == '') {
            //     jQuery('#enquiry_date_error').html("Please Enter Enquiry Date");
            //     jQuery('#enquiry_date_error').show().delay(0).fadeIn('show');
            //     jQuery('#enquiry_date_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#enquiry_date').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
          
            // var client_name = jQuery("#client_name").val();
            // if (client_name == '') {
            //     jQuery('#client_name_error').html("Please Enter Client Name");
            //     jQuery('#client_name_error').show().delay(0).fadeIn('show');
            //     jQuery('#client_name_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#client_name').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
         
            // var client_mobile = jQuery("#client_mobile").val();
            // if (client_mobile == '') {
            //     jQuery('#client_mobile_error').html("Please Enter Client Mobile Number");
            //     jQuery('#client_mobile_error').show().delay(0).fadeIn('show');
            //     jQuery('#client_mobile_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#client_mobile').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // if (client_mobile != '') {
            //     var filter = /^\d{7}$/;
            //     if (client_mobile.length < 7 || client_mobile.length > 15) {
            //         jQuery('#client_mobile_error').html("Please Enter Valid Mobile Number");
            //         jQuery('#client_mobile_error').show().delay(0).fadeIn('show');
            //         jQuery('#client_mobile_error').show().delay(2000).fadeOut('show');
            //         $('html, body').animate({
            //             scrollTop: $('#client_mobile').offset().top - 150
            //         }, 1000);
            //         return false;
            //     }
            // }
            // var contact_person = jQuery("#contact_person").val();
            // if (contact_person == '') {
            //     jQuery('#contact_person_error').html("Please Enter Contact Person Name");
            //     jQuery('#contact_person_error').show().delay(0).fadeIn('show');
            //     jQuery('#contact_person_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#contact_person').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
             // var contact_person_mobile = jQuery("#contact_person_mobile").val();
            // if (contact_person_mobile == '') {
            //     jQuery('#contact_person_mobile_error').html("Please Enter Contact Person Mobile Number");
            //     jQuery('#contact_person_mobile_error').show().delay(0).fadeIn('show');
            //     jQuery('#contact_person_mobile_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#contact_person_mobile').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // if (contact_person_mobile != '') {
            //     var filter = /^\d{7}$/;
            //     if (contact_person_mobile.length < 7 || contact_person_mobile.length > 15) {
            //         jQuery('#contact_person_mobile_error').html("Please Enter Valid Mobile Number");
            //         jQuery('#contact_person_mobile_error').show().delay(0).fadeIn('show');
            //         jQuery('#contact_person_mobile_error').show().delay(2000).fadeOut('show');
            //         $('html, body').animate({
            //             scrollTop: $('#contact_person_mobile').offset().top - 150
            //         }, 1000);
            //         return false;
            //     }
            // }
            // var address = jQuery("#address").val();
            // if (address == '') {
            //     jQuery('#address_error').html("Please Enter Address");
            //     jQuery('#address_error').show().delay(0).fadeIn('show');
            //     jQuery('#address_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#address').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            //  if (service == '30') {
            // var desc_of_goods = jQuery("#desc_of_goods").val();
            // if (desc_of_goods == '') {
            //     jQuery('#desc_of_goods_error').html("Please Enter Description of Goods");
            //     jQuery('#desc_of_goods_error').show().delay(0).fadeIn('show');
            //     jQuery('#desc_of_goods_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#desc_of_goods').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var service_required = jQuery("#service_required").val();
            // if (service_required == '') {
            //     jQuery('#service_required_error').html("Please Enter Service Required");
            //     jQuery('#service_required_error').show().delay(0).fadeIn('show');
            //     jQuery('#service_required_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#service_required').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var mode_of_transport = jQuery("#mode_of_transport").val();
            // if (mode_of_transport == '') {
            //     jQuery('#mode_of_transport_error').html("Please Enter Mode of Transport");
            //     jQuery('#mode_of_transport_error').show().delay(0).fadeIn('show');
            //     jQuery('#mode_of_transport_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#mode_of_transport').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var estimated_volume = jQuery("#estimated_volume").val();
            // if (estimated_volume == '') {
            //     jQuery('#estimated_volume_error').html("Please Enter Estimated Volume (CBM)");
            //     jQuery('#estimated_volume_error').show().delay(0).fadeIn('show');
            //     jQuery('#estimated_volume_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#estimated_volume').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var origin_add = jQuery("#origin_add").val();
            // if (origin_add == '') {
            //     jQuery('#origin_add_error').html("Please Enter Origin Address");
            //     jQuery('#origin_add_error').show().delay(0).fadeIn('show');
            //     jQuery('#origin_add_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#origin_add').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var origin_country = jQuery("#origin_country").val();
            // if (origin_country == '') {
            //     jQuery('#origin_country_error').html("Please Select Origin Country");
            //     jQuery('#origin_country_error').show().delay(0).fadeIn('show');
            //     jQuery('#origin_country_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#origin_country').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var origin_state = jQuery("#origin_state").val();
            // if (origin_state == '') {
            //     jQuery('#origin_state_error').html("Please Select Origin State");
            //     jQuery('#origin_state_error').show().delay(0).fadeIn('show');
            //     jQuery('#origin_state_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#origin_state').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var origin_city = jQuery("#origin_city").val();
            // if (origin_city == '') {
            //     jQuery('#origin_city_error').html("Please Select Origin City");
            //     jQuery('#origin_city_error').show().delay(0).fadeIn('show');
            //     jQuery('#origin_city_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#origin_city').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var origin_location = jQuery("#origin_location").val();
            // if (origin_location == '') {
            //     jQuery('#origin_location_error').html("Please Select Origin Location");
            //     jQuery('#origin_location_error').show().delay(0).fadeIn('show');
            //     jQuery('#origin_location_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#origin_location').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var origin_zip_post = jQuery("#origin_zip_post").val();
            // if (origin_zip_post == '') {
            //     jQuery('#origin_zip_post_error').html("Please Select Origin Zip/POST Code");
            //     jQuery('#origin_zip_post_error').show().delay(0).fadeIn('show');
            //     jQuery('#origin_zip_post_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#origin_zip_post').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var destination_add = jQuery("#destination_add").val();
            // if (destination_add == '') {
            //     jQuery('#destination_add_error').html("Please Enter Destination Address");
            //     jQuery('#destination_add_error').show().delay(0).fadeIn('show');
            //     jQuery('#destination_add_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#destination_add').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var desti_country = jQuery("#desti_country").val();
            // if (desti_country == '') {
            //     jQuery('#desti_country_error').html("Please Select Destination Country");
            //     jQuery('#desti_country_error').show().delay(0).fadeIn('show');
            //     jQuery('#desti_country_error').show().delay(2000).fadeOut('show
            //     $('html, body').animate({
            //         scrollTop: $('#desti_country').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var desti_state = jQuery("#desti_state").val();
            // if (desti_state == '') {
            //     jQuery('#desti_state_error').html("Please Select Destination State");
            //     jQuery('#desti_state_error').show().delay(0).fadeIn('show');
            //     jQuery('#desti_state_error').show().delay(2000).fadeOut('show
            //     $('html, body').animate({
            //         scrollTop: $('#desti_state').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var desti_city = jQuery("#desti_city").val();
            // if (desti_city == '') {
            //     jQuery('#desti_city_error').html("Please Select Destination City");
            //     jQuery('#desti_city_error').show().delay(0).fadeIn('show');
            //     jQuery('#desti_city_error').show().delay(2000).fadeOut('show
            //     $('html, body').animate({
            //         scrollTop: $('#desti_city').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var desti_location = jQuery("#desti_location").val();
            // if (desti_location == '') {
            //     jQuery('#desti_location_error').html("Please Select Destination Location");
            //     jQuery('#desti_location_error').show().delay(0).fadeIn('show');
            //     jQuery('#desti_location_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#desti_location').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var desti_zip_post = jQuery("#desti_zip_post").val();
            // if (desti_zip_post == '') {
            //     jQuery('#desti_zip_post_error').html("Please Select Destination Zip/POST Code");
            //     jQuery('#desti_zip_post_error').show().delay(0).fadeIn('show');
            //     jQuery('#desti_zip_post_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#desti_zip_post').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // }
            // var sourcelead_id = jQuery("#sourcelead_id").val();
            // if (sourcelead_id == '') {
            //     jQuery('#sourcelead_id_error').html("Please Select Source of Contact");
            //     jQuery('#sourcelead_id_error').show().delay(0).fadeIn('show');
            //     jQuery('#sourcelead_id_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#sourcelead_id').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var enquiry_mode = jQuery("#enquiry_mode").val();
            // if (enquiry_mode == '') {
            //     jQuery('#enquiry_mode_error').html("Please Select Enquiry Mode");
            //     jQuery('#enquiry_mode_error').show().delay(0).fadeIn('show');
            //     jQuery('#enquiry_mode_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#enquiry_mode').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var status_id = jQuery("#status_id").val();
            // if (status_id == '') {
            //     jQuery('#status_id_error').html("Please Select Status");
            //     jQuery('#status_id_error').show().delay(0).fadeIn('show');
            //     jQuery('#status_id_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#status_id').offset().top - 150
            //     }, 1000);
            //     return false;
            // }
            // var salesperson_id = jQuery("#salesperson_id").val();
            // if (salesperson_id == '') {
            //     jQuery('#salesperson_id_error').html("Please Select Salesperson");
            //     jQuery('#salesperson_id_error').show().delay(0).fadeIn('show');
            //     jQuery('#salesperson_id_error').show().delay(2000).fadeOut('show');
            //     $('html, body').animate({
            //         scrollTop: $('#salesperson_id').offset().top - 150
            //     }, 1000);
            //     return false;
            // }



            $('#spinner_button').show();
            $('#submit_button').hide();
            $('#category_form').submit();
        }
    </script>
    <script type="text/javascript">
        function validateNumber(event) {
            var key = window.event ? event.keyCode : event.which;
            if (event.keyCode === 8 || event.keyCode === 46) {
                return true;
            } else if (key < 48 || key > 57) {
                return false;
            } else {
                return true;
            }
        }
    </script>
    <script type="text/javascript">
        $(function() {
            $('#enquiry_date').datepicker({
                format: 'yyyy-mm-dd', // Set the desired date format yyyy-mm-dd
                // autoclose: true,
                todayHighlight: true
            });
        });
        
    </script>
    
 
@stop
