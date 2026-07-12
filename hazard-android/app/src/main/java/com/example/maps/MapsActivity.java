package com.example.maps;

import android.Manifest;
import android.content.pm.PackageManager;
import android.graphics.Bitmap;
import android.graphics.drawable.Drawable;
import android.os.Bundle;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.EditText;
import android.widget.RadioButton;
import android.widget.RadioGroup;
import android.widget.Spinner;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.core.app.ActivityCompat;
import androidx.fragment.app.FragmentActivity;

import com.android.volley.DefaultRetryPolicy;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;
import com.bumptech.glide.Glide;
import com.bumptech.glide.request.target.CustomTarget;
import com.bumptech.glide.request.transition.Transition;
import androidx.activity.EdgeToEdge;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import com.google.android.gms.location.FusedLocationProviderClient;
import com.google.android.gms.location.LocationServices;
import com.google.android.gms.maps.CameraUpdateFactory;
import com.google.android.gms.maps.GoogleMap;
import com.google.android.gms.maps.OnMapReadyCallback;
import com.google.android.gms.maps.SupportMapFragment;
import com.google.android.gms.maps.model.BitmapDescriptorFactory;
import com.google.android.gms.maps.model.LatLng;
import com.google.android.gms.maps.model.MarkerOptions;
import com.google.android.gms.maps.model.Marker;
import com.google.android.material.bottomsheet.BottomSheetBehavior;
import com.google.android.material.floatingactionbutton.FloatingActionButton;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.HashMap;
import java.util.Locale;
import java.util.Map;

public class MapsActivity extends BaseActivity implements OnMapReadyCallback {

    private GoogleMap mMap;
    private FusedLocationProviderClient fusedLocationClient;
    private BottomSheetBehavior<View> bottomSheetBehavior;
    private EditText etName, etDesc;
    private RadioGroup rgCategory;
    private Spinner spinnerDetail;
    private double currentLat, currentLon;
    private Hazard selectedHazard;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        EdgeToEdge.enable(this);
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_maps);

        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.maps_root), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            
            // Apply top padding to the bottom sheet content specifically to avoid status bar overlap
            View bottomSheetContent = findViewById(R.id.llBottomSheetContent);
            if (bottomSheetContent != null) {
                bottomSheetContent.setPadding(
                    bottomSheetContent.getPaddingLeft(),
                    systemBars.top + 24, // Original 24dp padding + status bar
                    bottomSheetContent.getPaddingRight(),
                    systemBars.bottom + 24 // Original 24dp padding + navigation bar
                );
            }
            
            // Adjust FAB margin to avoid navigation bar
            View fab = findViewById(R.id.fabReport);
            if (fab != null) {
                ViewGroup.MarginLayoutParams lp = (ViewGroup.MarginLayoutParams) fab.getLayoutParams();
                lp.bottomMargin = 16 + systemBars.bottom;
                fab.setLayoutParams(lp);
            }

            return insets;
        });

        fusedLocationClient = LocationServices.getFusedLocationProviderClient(this);

        // Initialize Bottom Sheet UI
        View bottomSheet = findViewById(R.id.bottomSheetReport);
        bottomSheetBehavior = BottomSheetBehavior.from(bottomSheet);
        bottomSheetBehavior.setState(BottomSheetBehavior.STATE_HIDDEN);

        etName = findViewById(R.id.etReportName);
        etDesc = findViewById(R.id.etReportDesc);
        rgCategory = findViewById(R.id.rgReportCategory);
        spinnerDetail = findViewById(R.id.spinnerReportDetail);
        Button btnSubmit = findViewById(R.id.btnSubmitReport);
        FloatingActionButton fabReport = findViewById(R.id.fabReport);

        setupCategorySelection();

        fabReport.setOnClickListener(v -> {
            if (bottomSheetBehavior.getState() != BottomSheetBehavior.STATE_EXPANDED) {
                bottomSheetBehavior.setState(BottomSheetBehavior.STATE_EXPANDED);
            } else {
                bottomSheetBehavior.setState(BottomSheetBehavior.STATE_HIDDEN);
            }
        });

        btnSubmit.setOnClickListener(v -> submitReport());

        SupportMapFragment mapFragment = (SupportMapFragment) getSupportFragmentManager()
                .findFragmentById(R.id.map);
        if (mapFragment != null) {
            mapFragment.getMapAsync(this);
        }
    }

    @Override
    public void onMapReady(GoogleMap googleMap) {
        mMap = googleMap;

        mMap.setInfoWindowAdapter(new GoogleMap.InfoWindowAdapter() {
            @Override
            public View getInfoWindow(@NonNull Marker marker) {
                return null;
            }

            @Override
            public View getInfoContents(@NonNull Marker marker) {
                View infoWindow = getLayoutInflater().inflate(R.layout.custom_info_window, null);

                TextView tvTitle = infoWindow.findViewById(R.id.tvInfoTitle);
                TextView tvSnippet = infoWindow.findViewById(R.id.tvInfoSnippet);

                tvTitle.setText(marker.getTitle());
                tvSnippet.setText(marker.getSnippet());

                return infoWindow;
            }
        });

        if (ActivityCompat.checkSelfPermission(this, Manifest.permission.ACCESS_FINE_LOCATION) != PackageManager.PERMISSION_GRANTED) {
            ActivityCompat.requestPermissions(this, new String[]{Manifest.permission.ACCESS_FINE_LOCATION}, 1);
        } else {
            mMap.setMyLocationEnabled(true);
            
            // Check if we came from HazardListActivity
            selectedHazard = (Hazard) getIntent().getSerializableExtra("selected_hazard");
            if (selectedHazard != null) {
                LatLng pos = new LatLng(selectedHazard.getLatitude(), selectedHazard.getLongitude());
                mMap.animateCamera(CameraUpdateFactory.newLatLngZoom(pos, 18));
            } else {
                zoomToCurrentLocation();
            }
        }

        fetchMarkersFromServer();
    }

    private void zoomToCurrentLocation() {
        if (ActivityCompat.checkSelfPermission(this, Manifest.permission.ACCESS_FINE_LOCATION) == PackageManager.PERMISSION_GRANTED) {
            fusedLocationClient.getLastLocation().addOnSuccessListener(this, location -> {
                if (location != null) {
                    currentLat = location.getLatitude();
                    currentLon = location.getLongitude();
                    LatLng current = new LatLng(currentLat, currentLon);
                    mMap.animateCamera(CameraUpdateFactory.newLatLngZoom(current, 15));
                }
            });
        }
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

    private void submitReport() {
        String name = etName.getText().toString().trim();
        String description = etDesc.getText().toString().trim();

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

        // Get location from map center if GPS isn't perfect, or use current location
        LatLng center = mMap.getCameraPosition().target;
        double reportLat = center.latitude;
        double reportLon = center.longitude;

        String url = getString(R.string.url_add_hazard);

        RequestQueue queue = Volley.newRequestQueue(this);
        StringRequest stringRequest = new StringRequest(Request.Method.POST, url,
                response -> {
                    Toast.makeText(MapsActivity.this, "Report Submitted Successfully!", Toast.LENGTH_LONG).show();
                    bottomSheetBehavior.setState(BottomSheetBehavior.STATE_HIDDEN);
                    etName.setText("");
                    etDesc.setText("");
                    fetchMarkersFromServer(); // Refresh markers
                },
                error -> {
                    String message = "Submission failed. URL: " + url + "\n";
                    if (error.networkResponse != null) {
                        message += "Status: " + error.networkResponse.statusCode;
                    } else {
                        message += "Error: " + error.toString();
                    }
                    Toast.makeText(MapsActivity.this, message, Toast.LENGTH_LONG).show();
                }) {
            @Override
            protected Map<String, String> getParams() {
                Map<String, String> params = new HashMap<>();
                params.put("user_name", name);
                params.put("description", description);
                params.put("category", category);
                params.put("hazard_detail", detail);
                params.put("latitude", String.valueOf(reportLat));
                params.put("longitude", String.valueOf(reportLon));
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

    private void fetchMarkersFromServer() {
        String url = getString(R.string.url_get_hazards);
        android.util.Log.d("MapsActivity", "Fetching from: " + url);

        RequestQueue queue = Volley.newRequestQueue(this);
        StringRequest stringRequest = new StringRequest(Request.Method.GET, url,
                response -> {
                    android.util.Log.d("MapsActivity", "Raw Response: " + response);
                    if (response.trim().isEmpty()) {
                        Toast.makeText(this, "Server returned empty response", Toast.LENGTH_SHORT).show();
                        return;
                    }

                    try {
                        JSONArray array = new JSONArray(response);
                        int count = array.length();
                        mMap.clear();
                        
                        if (count == 0) {
                            Toast.makeText(this, "Database is empty (0 hazards)", Toast.LENGTH_SHORT).show();
                        } else {
                            Toast.makeText(this, "Loaded " + count + " hazards", Toast.LENGTH_SHORT).show();
                        }

                        for (int i = 0; i < count; i++) {
                            JSONObject obj = array.getJSONObject(i);
                            double lat = obj.optDouble("latitude", 0);
                            double lon = obj.optDouble("longitude", 0);
                            String category = obj.optString("category", "Hazard");
                            String description = obj.optString("description", "");
                            String reporter = obj.optString("user_name", "Anonymous");
                            String timestamp = obj.optString("timestamp", "");
                            String markerUrl = obj.optString("marker_url", "");

                            if (lat == 0 && lon == 0) continue;

                            LatLng pos = new LatLng(lat, lon);
                            String snippet = description + "\nBy: " + reporter + (timestamp.isEmpty() ? "" : " at " + timestamp);

                            if (!markerUrl.isEmpty() && !markerUrl.equals("null")) {
                                Glide.with(MapsActivity.this)
                                        .asBitmap()
                                        .load(markerUrl)
                                        .override(96, 120)
                                        .into(new CustomTarget<Bitmap>() {
                                            @Override
                                            public void onResourceReady(@NonNull Bitmap resource, @Nullable Transition<? super Bitmap> transition) {
                                                mMap.addMarker(new MarkerOptions().position(pos).title(category).snippet(snippet).icon(BitmapDescriptorFactory.fromBitmap(resource)));
                                            }
                                            @Override
                                            public void onLoadCleared(@Nullable Drawable placeholder) {}
                                            @Override
                                            public void onLoadFailed(@Nullable Drawable errorDrawable) {
                                                addDefaultMarker(pos, category, snippet, lat, lon);
                                            }
                                        });
                            } else {
                                addDefaultMarker(pos, category, snippet, lat, lon);
                            }
                        }
                    } catch (JSONException e) {
                        android.util.Log.e("MapsActivity", "JSON Error: " + e.getMessage() + ". Response was: " + response);
                        Toast.makeText(this, "Invalid Data: " + response, Toast.LENGTH_LONG).show();
                    }
                },
                error -> {
                    String msg = "Connection Failed.";
                    if (error instanceof com.android.volley.NoConnectionError) msg = "Server Unreachable. Check Hotspot/IP.";
                    else if (error instanceof com.android.volley.TimeoutError) msg = "Connection Timeout.";
                    
                    android.util.Log.e("MapsActivity", "Volley Error: " + error.toString());
                    Toast.makeText(this, msg + "\nURL: " + url, Toast.LENGTH_LONG).show();
                });

        stringRequest.setRetryPolicy(new DefaultRetryPolicy(10000, 1, 1.0f));
        queue.add(stringRequest);
    }

    private void addDefaultMarker(LatLng pos, String category, String snippet, double lat, double lon) {
        float hue = getMarkerHue(category);
        Marker marker = mMap.addMarker(new MarkerOptions()
                .position(pos)
                .title(category)
                .snippet(snippet)
                .icon(BitmapDescriptorFactory.defaultMarker(hue)));

        checkAutoOpen(marker, lat, lon);
    }

    private void checkAutoOpen(Marker marker, double lat, double lon) {
        if (selectedHazard != null &&
                selectedHazard.getLatitude() == lat &&
                selectedHazard.getLongitude() == lon) {
            marker.showInfoWindow();
        }
    }

    private float getMarkerHue(String category) {
        switch (category) {
            case "Road Hazards":
                return BitmapDescriptorFactory.HUE_ORANGE; // More visible than red
            case "Environmental Hazards":
                return BitmapDescriptorFactory.HUE_CYAN;
            case "Building Hazards":
                return BitmapDescriptorFactory.HUE_MAGENTA;
            default:
                return BitmapDescriptorFactory.HUE_VIOLET;
        }
    }

    @Override
    public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions, @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);
        if (requestCode == 1 && grantResults.length > 0 && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
            if (ActivityCompat.checkSelfPermission(this, Manifest.permission.ACCESS_FINE_LOCATION) == PackageManager.PERMISSION_GRANTED) {
                mMap.setMyLocationEnabled(true);
                zoomToCurrentLocation();
            }
        }
    }
}
