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
                    <h3 class="page-title">Survey Asssign</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Add Survey Asssign</li>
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
                       
                        <form id="erp_enquiry_form" action="{{ route('erp_survey.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Enquiry ID</label>
                                        <input id="inquiry_id" name="inquiry_id" type="text" class="form-control"
                                            value="{{ $followup_data->quote_no }}" readonly/>
                                        <input id="inquiry_id_hidden" name="inquiry_id_hidden" type="hidden" class="form-control" value="{{ $followup_data->id }}" />
                                        <p class="form-error-text" id="name_error" style="color: red;"></p>
                                    </div>
                                </div>   
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Survey ID</label>
                                        <input id="survey_id" name="survey_id" type="text" class="form-control"
                                            value="{{ $followup_data->survey_id }}" readonly/>
                                        <input id="survey_id" name="survey_id" type="hidden" class="form-control" value="{{ $followup_data->survey_id }}" />
                                        <input id="survey_id_hidden" name="survey_id_hidden" type="hidden" class="form-control" value="{{ $followup_data->survey_id }}" />
                                    </div>
                                </div> 
                            </div>

                            <div class="row">
                                <div class="form-group col-lg-6">
                                        <label for="name">Client Name</label>
                                        <input id="client_name" name="client_name" type="text" class="form-control" value="{{$followup_data->client_name}}"
                                        placeholder="Enter Client Name" readonly/>
                                        <p class="form-error-text" id="client_name_error" style="color: red;"></p>
                                    </div>  

                                    <div class="form-group col-lg-6">
                                        <label for="name">Client Mobile</label>
                                        <input id="client_mobile" name="client_mobile" type="text" class="form-control"  value="{{$followup_data->client_mobile}}"
                                        placeholder="Enter Client Mobile" readonly/>
                                        <p class="form-error-text" id="client_mobile_error" style="color: red;"></p>
                                    </div> 
                                    <div class="form-group col-lg-6">
                                        <label for="name">Contact Person</label>
                                        <input id="contact_person" name="contact_person" type="text" class="form-control " value="{{$followup_data->contact_person}}"
                                        placeholder="Enter Contact Person" readonly/>
                                        <p class="form-error-text" id="contact_person_error" style="color: red;"></p>
                                    </div>    

                                    <div class="form-group col-lg-6">
                                        <label for="name">Contact Person Mobile</label>
                                        <input id="contact_person_mobile" name="contact_person_mobile" type="text" class="form-control " value="{{$followup_data->contact_person_mobile}}"
                                        placeholder="Enter Contact Person Mobile" readonly/>
                                        <p class="form-error-text" id="contact_person_mobile_error" style="color: red;"></p>
                                    </div> 

                                    <div class="form-group col-lg-12">
                                        <label for="name">Address:</label>
                                        <textarea name="address" id="address" cols="5" rows="5" class="form-control "
                                            placeholder="Enter Address" readonly>{{$followup_data->address}}</textarea>
                                    </div>
                            </div>

                            @if($followup_data->service == 30)
                                <div class="row">
                                    
                                     <div class="form-group col-lg-12">
                                        <h5>Move Details:</h5>
                                     </div> 
                                          <div class="form-group col-lg-6">
                                            <label for="name">Description of Goods</label>
                                            <input id="desc_of_goods" name="desc_of_goods" type="text" class="form-control " value="{{ $followup_data->desc_of_goods }}"
                                            placeholder="Enter Description of Goods" readonly/>
                                            <p class="form-error-text" id="desc_of_goods_error" style="color: red;"></p>
                                        </div> 
                                        <div class="form-group col-lg-6">
                                            <label for="name">Service Required</label>
                                            <input id="service_required" name="service_required" type="text" class="form-control " value="{{ $followup_data->service_required }}"
                                            placeholder="Enter Service Required" readonly/>
                                            <p class="form-error-text" id="service_required_error" style="color: red;"></p>
                                        </div> 
                                        <div class="form-group col-lg-6">
                                            <label for="name">Mode of Transport</label>
                                            <input id="mode_of_transport" name="mode_of_transport" type="text" class="form-control " value="{{ $followup_data->mode_of_transport }}"
                                            placeholder="Enter Mode of Transport" readonly/>
                                            <p class="form-error-text" id="mode_of_transport_error" style="color: red;"></p>
                                        </div> 
                                        <div class="form-group col-lg-6">
                                            <label for="name">Estimated Volume (CBM)</label>
                                            <input id="estimated_volume" name="estimated_volume" type="text" class="form-control " value="{{ $followup_data->estimated_volume }}"
                                            placeholder="Enter Estimated Volume (CBM)" readonly/>
                                            <p class="form-error-text" id="estimated_volume_error" style="color: red;"></p>
                                        </div> 
                                        <div class="col-lg-6"><b>Origin:/Pick up</b>
                                            <div class="form-group ">
                                                <label for="name">Address:</label>
                                                <input id="origin_add" name="origin_add" type="text" class="form-control "
                                                    placeholder="Enter Origin Address" value="{{$followup_data->origin_add}}" readonly/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Country:</label>
                                                <select name="origin_country" id="origin_country" class="form-select form-control " disabled/>
                                                <option value="">Select Country</option>
                                                @foreach ($country_data as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $followup_data->origin_country ? 'selected' : '' }}>
                                                    {{ $country->country }}</option>
                                                 @endforeach
                                            </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">State:</label>
                                                <input id="origin_state" name="origin_state" type="text" class="form-control "
                                                placeholder="Enter Origin State" value="{{$followup_data->origin_state}}" readonly />
                                            </div>
                                            <div class="form-group">
                                                <label for="name">City:</label>
                                                <input id="origin_city" name="origin_city" type="text" class="form-control "
                                                placeholder="Enter Origin City" value="{{$followup_data->origin_city}}" readonly/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Location:</label>
                                                <input id="origin_location" name="origin_location" type="text" class="form-control "
                                                placeholder="Enter Origin Location" value="{{$followup_data->origin_location}}" readonly/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">ZIP/POST Code:</label>
                                                <input id="origin_zip_post" name="origin_zip_post" type="text" class="form-control "
                                                placeholder="Enter Origin ZIP/POST Code"  value="{{$followup_data->origin_zip_post}}" readonly/>
                                            </div>
                                        </div>
                                        <div class="col-lg-6"><b>Destination:/Delivery</b>
                                            <div class="form-group">
                                                <label for="name">Address:</label>
                                                <input id="desti_add" name="desti_add" type="text" class="form-control "
                                                placeholder="Enter Destination Address" value="{{$followup_data->desti_add}}" readonly/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Country:</label>
                                                <select name="desti_country" id="desti_country" class="form-select form-control " disabled/>
                                                <option value="">Select Country</option>
                                                @foreach ($country_data as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $followup_data->desti_country ? 'selected' : '' }}>
                                                    {{ $country->country }}</option>
                                            @endforeach
                                            </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">State:</label>
                                                <input id="desti_state" name="desti_state" type="text" class="form-control "
                                                placeholder="Enter Destination State" value="{{$followup_data->desti_state}}" readonly/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">City:</label>
                                                <input id="desti_city" name="desti_city" type="text" class="form-control "
                                                placeholder="Enter Destination City" value="{{$followup_data->desti_city}}" readonly/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">Location:</label>
                                                <input id="desti_location" name="desti_location" type="text" class="form-control "
                                                placeholder="Enter Destination Location" value="{{$followup_data->desti_location}}" readonly/>
                                            </div>
                                            <div class="form-group">
                                                <label for="name">ZIP/POST Code:</label>
                                                <input id="desti_zip_post" name="desti_zip_post" type="text" class="form-control "
                                                placeholder="Enter Destination ZIP/POST Code" value="{{$followup_data->desti_zip_post}}" readonly/>
                                            </div>
                                        </div>
                                    </div>

                            @endif
                            <div class="row">   
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name">Map Link</label>
                                        <input id="map_link" name="map_link" type="text" class="form-control"
                                            value="{{ $followup_data->map_link ??  '' }}" autocomplete="off" />
                                        <p class="form-error-text" id="map_link_error" style="color: red;"></p>
                                    </div>
                                </div>
                                </div>


                            <div class="row">   
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Survey Type:</label>
                                       <select class="form-control form-select select" id="survey_type" name="survey_type">
                                        <option value="">Select Survey Type</option>
                                        @foreach ($surveyor_type as $surveyor_type_data)
                                        <option value="{{ $surveyor_type_data->id }}" @if($surveyor_type_data->id == $followup_data->survey_type)  {{'selected'}} @endif >
                                            {{ $surveyor_type_data->surveyor_type }}
                                        </option>
                                    @endforeach
                                       </select>
                                        <p class="form-error-text" id="survey_type_error" style="color: red;"></p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Survey Date:</label>
                                        <input id="survey_date" name="survey_date" type="text" class="form-control"
                                            value="{{ $followup_data->s_date !== '0000-00-00' ? $followup_data->s_date : '' }}" autocomplete="off" />
                                        <p class="form-error-text" id="survey_date_error" style="color: red;"></p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Surveyor:</label>
                                        <select name="surveyor_name" id="surveyor_name" class="form-control form-select select">
                                            <option value="">Select Surveyor</option>
                                            @foreach($vendors_data as $data)
                                            <option value="{{$data->id}}"  @if($data->id == $followup_data->surveyor) {{ 'selected' }} @endif>{{$data->name}}</option>
                                            @endforeach
                                        </select>
                                        <p class="form-error-text" id="surveyor_name_error" style="color: red;"></p>
                                    </div>
                                </div>
                                <div class="form-group col-lg-6">
                                    <label for="name">Status:</label>
                                    <select name="status_id" id="status_id" class="form-control form-select gen_info_val_blank select">
                                        <option value="">Select Status</option>
                                        <option value="1" {{ $enquiry_status->status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="2" {{ $enquiry_status->status == '2' ? 'selected' : '' }}>Completed</option>
                                        <option value="3" {{ $enquiry_status->status == '3' ? 'selected' : '' }}>Followup</option>
                                        <option value="4" {{ $enquiry_status->status == '4' ? 'selected' : '' }}>Lost</option>
                                    </select>
                                    <p class="form-error-text" id="status_id_error" style="color: red;"></p>
                                </div>
                                <div class="form-group col-lg-12">
                                    <label for="name">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" placeholder="Enter Notes" >{{ $enquiry_status->notes ?? '' }}</textarea>
                                    <p class="form-error-text" id="notes_error" style="color: red;"></p>
                                </div> 
                            </div>
                                
                             
                            <div class="text-end mt-4 ">
                                <a class="btn btn-primary" href="{{ route('erp_enquiry.lists') }}"> Cancel</a>
                                <button class="btn btn-primary mb-1" type="button" disabled id="spinner_button"
                                    style="display: none;">
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    Loading...
                                </button>
                                <button type="button" class="btn btn-primary" onclick="javascript:category_validation()"
                                    id="submit_button">Submit</button>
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

    $(function() {
            $('#survey_date').datepicker({
                format: 'yyyy-mm-dd', // Set the desired date format yyyy-mm-dd
                // autoclose: true,
                todayHighlight: true
            });
        });

        $(document).ready(function() {
            $('#surveyor_name').select2({
                placeholder: "Select Surveyor",
                allowClear: true
            });
        });

   $(document).ready(function () {
        // Call it once on page load using the current selected value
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
</script>
    <script>
        function category_validation() {

            var survey_type = jQuery("#survey_type").val();
            if (survey_type == '') {
                jQuery('#survey_type_error').html("Please Select Survey Type");
                jQuery('#survey_type_error').show().delay(0).fadeIn('show');
                jQuery('#survey_type_error').show().delay(2000).fadeOut('show');
                $('html, body').animate({
                    scrollTop: $('#survey_type').offset().top - 150
                }, 1000);
                return false;
            }

            var survey_date = jQuery("#survey_date").val();
            if (survey_date == '') {
                jQuery('#survey_date_error').html("Please Select Survey Date");
                jQuery('#survey_date_error').show().delay(0).fadeIn('show');
                jQuery('#survey_date_error').show().delay(2000).fadeOut('show');
                $('html, body').animate({
                    scrollTop: $('#survey_date').offset().top - 150
                }, 1000);
                return false;
            }

            var surveyor_name = jQuery("#surveyor_name").val();
            if (surveyor_name == '') {
                jQuery('#surveyor_name_error').html("Please Select Surveyor Name");
                jQuery('#surveyor_name_error').show().delay(0).fadeIn('show');
                jQuery('#surveyor_name_error').show().delay(2000).fadeOut('show');
                $('html, body').animate({
                    scrollTop: $('#surveyor_name').offset().top - 150
                }, 1000);
                return false;
            }

            var status_id = jQuery("#status_id").val();
            if (status_id == '') {
                jQuery('#status_id_error').html("Please Select Status");
                jQuery('#status_id_error').show().delay(0).fadeIn('show');
                jQuery('#status_id_error').show().delay(2000).fadeOut('show');
                $('html, body').animate({
                    scrollTop: $('#status_id').offset().top - 150
                }, 1000);
                return false;
            }


           
          
        
            $('#spinner_button').show();
            $('#submit_button').hide();
            $('#erp_enquiry_form').submit();
        }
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
