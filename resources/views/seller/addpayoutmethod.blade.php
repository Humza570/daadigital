@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Payout Method</div>

                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form id="payout_form" method="POST" action="{{ route('payout_methods.store') }}">
                        @csrf
                        <div id="section1">
                            <div class="form-group">
                                <label for="dob">Date of Birth:</label>
                                <input type="date" class="form-control" id="dob" name="dob" @if(isset($payout->dob)) value="{{ $payout->dob }}" @else value="{{ old('dob') }}" @endif required>
                            </div>

                            <div class="form-group">
                                <label for="gov_id">Government ID:</label>
                                <input type="text" class="form-control" id="gov_id" name="gov_id" @if(isset($payout->gov_id)) value="{{ $payout->gov_id }}" @else value="{{ old('gov_id') }}" @endif required>
                            </div>

                            <div class="form-group">
                                <label for="address">Address:</label>
                                <input type="text" class="form-control" id="address" name="address" @if(isset($payout->address)) value="{{ $payout->address }}" @else value="{{ old('address') }}" @endif required>
                            </div>

                            <div class="form-group">
                                <label for="country">Country:</label>
                                <select id="country" class="form-control" @error('country') is-invalid @enderror name="country" @if(isset($payout->country)) value="{{ $payout->country }}" @else value="{{ old('country') }}" @endif required autocomplete="country" autofocus>
                                    <option value="">Select Country</option>
                                    @foreach (\App\Models\Country::all() as $country)
                                    <option value="{{ $country->id }}" @if(isset($payout->country)) @if($payout->country==$country->id) selected @endif @endif >{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="city">City:</label>
                                <select id="city" class="form-control" @error('city') is-invalid @enderror name="city" @if(isset($payout->city)) value="{{ $payout->city }}" @else value="{{ old('city') }}" @endif required autocomplete="city" autofocus>
                                    <option value="">Select City</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="postal_code">Postal Code:</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" @if(isset($payout->postal_code)) value="{{ $payout->postal_code }}" @else value="{{ old('postal_code') }}" @endif required>
                            </div>
                            <button type="button" class="btn btn-primary" onclick="showSection(2)">Next</button>
                        </div>

                        <div id="section2" style="display: none;">
                            <div class="form-group">
                                <label for="bank_name">Bank Name:</label>
                                <input type="text" class="form-control" id="bank_name" name="bank_name" @if(isset($payout->bank_name)) value="{{ $payout->bank_name }}" @else value="{{ old('bank_name') }}" @endif required>
                            </div>

                            <div class="form-group">
                                <label for="account_holdername">Account Holder Name:</label>
                                <input type="text" class="form-control" id="account_holdername" name="account_holdername" @if(isset($payout->account_holdername)) value="{{ $payout->account_holdername }}" @else value="{{ old('account_holdername') }}" @endif required>
                            </div>
                            <div class="form-group">
                                <label for="account_number">Account Number:</label>
                                <input type="text" class="form-control" id="account_number" name="account_number" @if(isset($payout->account_number)) value="{{ $payout->account_number }}" @else value="{{ old('account_number') }}" @endif required>
                            </div>
                            <div class="form-group">
                                <label for="account_iban">Account IBAN:</label>
                                <input type="text" class="form-control" id="account_iban" name="account_iban" @if(isset($payout->account_iban)) value="{{ $payout->account_iban }}" @else value="{{ old('account_iban') }}" @endif required>
                            </div>
                            <button type="button" class="btn btn-secondary" onclick="showSection(1)">Previous</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>

                    <script>
                        function showSection(sectionNumber) {
                            // Hide all sections
                            document.querySelectorAll('[id^="section"]').forEach(function(section) {
                                section.style.display = 'none';
                            });

                            // Show the selected section
                            document.getElementById('section' + sectionNumber).style.display = 'block';
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // Check if there's an old value for the "country" field
        var oldCountry = "{{ old('country') }}";
        if (oldCountry) {
            $('#country').val(oldCountry);
        }
        // Trigger the "change" event to populate the city dropdown if needed
        $('#country').change(function() {
            if ($(this).val() != '') {
                $.ajax({
                    type: "GET",
                    url: "{{ route('getcontactcities') }}",
                    data: {
                        countryid: $(this).val(),
                    },
                    success: function(res, code) {
                        var resultSet = res.getcontactcities;
                        $('#city').html('');
                        $('#city').append('<option value="">Select City</option>');
                        for (var i = 0; i < resultSet.length; i++) {
                            var cityid = resultSet[i].id;
                            var cityname = resultSet[i].name;
                            $('#city').append('<option value="' + cityid + '" ' + 
    '@if(isset($payout->city)) @if($payout->city == "' + cityid + '") selected @endif @endif >'  + cityname + '</option>');
                        };
                        // Check if there's an old value for the "city" field
                        @if(isset($payout->city))
    var citypay = "{{ $payout->city }}";
    if (citypay) {
        $('#city').val(citypay);
    }
@endif

                        var oldCity = "{{ old('city') }}";
                        if (oldCity) {
                            $('#city').val(oldCity);
                        }
                    }
                });
            }
        });

        // Trigger the "change" event when the page loads
        $('#country').change();
    });
</script>
@endsection