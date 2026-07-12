package com.example.maps;

import android.Manifest;
import android.content.pm.PackageManager;
import android.os.Bundle;
import android.util.Log;
import android.widget.ArrayAdapter;
import android.widget.RadioButton;
import android.widget.RadioGroup;
import android.widget.Spinner;
import android.widget.TextView;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.annotation.NonNull;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import androidx.core.app.ActivityCompat;

import com.android.volley.DefaultRetryPolicy;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;
import com.google.android.gms.location.FusedLocationProviderClient;
import com.google.android.gms.location.LocationServices;
import com.google.android.gms.maps.CameraUpdateFactory;
import com.google.android.gms.maps.GoogleMap;
import com.google.android.gms.maps.OnMapReadyCallback;
import com.google.android.gms.maps.SupportMapFragment;
import com.google.android.gms.maps.model.LatLng;
import com.google.android.gms.maps.model.Marker;
import com.google.android.gms.maps.model.MarkerOptions;
import com.google.android.material.appbar.MaterialToolbar;
import com.google.android.material.button.MaterialButton;
import com.google.android.material.textfield.TextInputEditText;

import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.HashMap;
import java.util.Locale;
import java.util.Map;

public class ReportActivity extends BaseActivity implements OnMapReadyCallback {

    private static final String TAG = "ReportActivity";
    private TextInputEditText etUserName, etDescription;
    private RadioGroup rgCategory;
    private Spinner spinnerDetail;
    private TextView tvLocation;
    private FusedLocationProviderClient fusedLocationClient;
    private double latitude, longitude;
    private GoogleMap mMap;
    private Marker currentMarker;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        EdgeToEdge.enable(this);
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_report);

        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.report_root), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            
            // Apply top padding to AppBarLayout
            findViewById(R.id.appBarLayout).setPadding(0, systemBars.top, 0, 0);
            
            // Apply bottom padding to the content container to avoid navigation bar overlap
            findViewById(R.id.report_content).setPadding(24, 24, 24, systemBars.bottom + 24);
            
            return insets;
        });

        MaterialToolbar topAppBar = findViewById(R.id.topAppBar);
        topAppBar.setNavigationOnClickListener(v -> onBackPressed());

        etUserName = findViewById(R.id.etUserName);
        etDescription = findViewById(R.id.etDescription);
        rgCategory = findViewById(R.id.rgCategory);
        spinnerDetail = findViewById(R.id.spinnerDetail);
        tvLocation = findViewById(R.id.tvLocation);
        MaterialButton btnSubmit = findViewById(R.id.btnSubmit);

        fusedLocationClient = LocationServices.getFusedLocationProviderClient(this);

        SupportMapFragment mapFragment = (SupportMapFragment) getSupportFragmentManager()
                .findFragmentById(R.id.mapReport);
        if (mapFragment != null) {
            mapFragment.getMapAsync(this);
        }

        setupCategorySelection();
        getLastLocation();
        
        btnSubmit.setOnClickListener(v -> submitReport());
    }

    private void setupCategorySelection() {
        rgCategory.setOnCheckedChangeListener((group, checkedId) -> {
            int arrayResId;
            if (checkedId == R.id.rbRoad) {
                arrayResId = R.array.road_hazard_details;
            } else if (checkedId == R.id.rbEnv) {
                arrayResId = R.array.environmental_hazard_details;
            } else {
                arrayResId = R.array.building_hazard_details;
            }

            ArrayAdapter<CharSequence> adapter = ArrayAdapter.createFromResource(this,
                    arrayResId, android.R.layout.simple_spinner_item);
            adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
            spinnerDetail.setAdapter(adapter);
        });

        // Trigger first selection
        rgCategory.check(R.id.rbRoad);
    }

    @Override
    public void onMapReady(@NonNull GoogleMap googleMap) {
        mMap = googleMap;

        if (ActivityCompat.checkSelfPermission(this, Manifest.permission.ACCESS_FINE_LOCATION) == PackageManager.PERMISSION_GRANTED) {
            mMap.setMyLocationEnabled(true);
            mMap.getUiSettings().setMyLocationButtonEnabled(true);
        }

        if (latitude != 0 || longitude != 0) {
            updateMarker(new LatLng(latitude, longitude));
        }

        mMap.setOnMapClickListener(latLng -> {
            latitude = latLng.latitude;
            longitude = latLng.longitude;
            updateMarker(latLng);
        });
    }

    private void updateMarker(LatLng latLng) {
        if (mMap == null) return;
        if (currentMarker == null) {
            currentMarker = mMap.addMarker(new MarkerOptions()
                    .position(latLng)
                    .title("Hazard Location")
                    .draggable(true));
        } else {
            currentMarker.setPosition(latLng);
        }
        mMap.animateCamera(CameraUpdateFactory.newLatLngZoom(latLng, 15));
        updateLocationText(latLng.latitude, latLng.longitude);
    }

    private void updateLocationText(double lat, double lon) {
        tvLocation.setText(String.format(Locale.getDefault(), "Location: %.4f, %.4f", lat, lon));
    }

    private void getLastLocation() {
        if (ActivityCompat.checkSelfPermission(this, Manifest.permission.ACCESS_FINE_LOCATION) != PackageManager.PERMISSION_GRANTED) {
            ActivityCompat.requestPermissions(this, new String[]{Manifest.permission.ACCESS_FINE_LOCATION}, 1);
            return;
        }
        fusedLocationClient.getLastLocation().addOnSuccessListener(this, location -> {
            if (location != null) {
                latitude = location.getLatitude();
                longitude = location.getLongitude();
                if (mMap != null) updateMarker(new LatLng(latitude, longitude));
                else updateLocationText(latitude, longitude);
            }
        });
    }

    private void submitReport() {
        String name = etUserName.getText().toString().trim();
        String description = etDescription.getText().toString().trim();
        
        int selectedId = rgCategory.getCheckedRadioButtonId();
        RadioButton selectedRb = findViewById(selectedId);
        String category = selectedRb.getText().toString();
        
        String detail = spinnerDetail.getSelectedItem().toString();
        
        String timestamp = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault()).format(new Date());
        String device = android.os.Build.MODEL + " (Android " + android.os.Build.VERSION.RELEASE + ")";

        if (name.isEmpty() || description.isEmpty()) {
            Toast.makeText(this, "Please fill in all fields", Toast.LENGTH_SHORT).show();
            return;
        }

        if (latitude == 0 && longitude == 0) {
            Toast.makeText(this, "Please select a location on the map", Toast.LENGTH_SHORT).show();
            return;
        }

        String url = getString(R.string.url_add_hazard);
        Log.d(TAG, "Submitting to: " + url);

        RequestQueue queue = Volley.newRequestQueue(this);
        StringRequest stringRequest = new StringRequest(Request.Method.POST, url,
                response -> {
                    Toast.makeText(ReportActivity.this, "Report Submitted Successfully!", Toast.LENGTH_LONG).show();
                    finish();
                },
                error -> {
                    String errorMsg = "Submission failed. URL: " + url + "\n";
                    if (error.networkResponse != null) {
                        errorMsg += "Status Code: " + error.networkResponse.statusCode;
                    } else {
                        errorMsg += "Error: " + error.toString();
                    }
                    Log.e(TAG, errorMsg);
                    Toast.makeText(ReportActivity.this, errorMsg, Toast.LENGTH_LONG).show();
                }) {
            @Override
            protected Map<String, String> getParams() {
                Map<String, String> params = new HashMap<>();
                params.put("user_name", name);
                params.put("description", description);
                params.put("category", category);
                params.put("hazard_detail", detail);
                params.put("latitude", String.valueOf(latitude));
                params.put("longitude", String.valueOf(longitude));
                params.put("timestamp", timestamp);
                params.put("device_info", device);
                return params;
            }
        };

        stringRequest.setRetryPolicy(new DefaultRetryPolicy(
                15000,
                DefaultRetryPolicy.DEFAULT_MAX_RETRIES,
                DefaultRetryPolicy.DEFAULT_BACKOFF_MULT));

        queue.add(stringRequest);
    }

    @Override
    public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions, @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);
        if (requestCode == 1 && grantResults.length > 0 && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
            getLastLocation();
        }
    }
}
