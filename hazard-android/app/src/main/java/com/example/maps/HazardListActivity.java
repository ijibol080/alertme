package com.example.maps;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.List;

public class HazardListActivity extends BaseActivity {

    private RecyclerView rvHazards;
    private HazardAdapter adapter;
    private List<Hazard> hazardList;
    private ProgressBar progressBar;
    private TextView tvEmpty;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        EdgeToEdge.enable(this);
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_hazard_list);

        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.list_root), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            
            // Padding for AppBar
            findViewById(R.id.appBarLayout).setPadding(0, systemBars.top, 0, 0);
            
            // Padding for RecyclerView to avoid navigation bar
            rvHazards.setPadding(0, 0, 0, systemBars.bottom);
            rvHazards.setClipToPadding(false);

            return insets;
        });

        rvHazards = findViewById(R.id.rvHazards);
        progressBar = findViewById(R.id.progressBar);
        tvEmpty = findViewById(R.id.tvEmpty);

        // Setup Toolbar
        com.google.android.material.appbar.MaterialToolbar toolbar = findViewById(R.id.toolbar);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            getSupportActionBar().setHomeAsUpIndicator(android.R.drawable.ic_menu_directions); // Pretty back icon
        }
        toolbar.setNavigationOnClickListener(v -> onBackPressed());

        rvHazards.setLayoutManager(new LinearLayoutManager(this));
        hazardList = new ArrayList<>();
        adapter = new HazardAdapter(hazardList, hazard -> {
            // When an item is clicked, go to MapsActivity and show this marker
            Intent intent = new Intent(HazardListActivity.this, MapsActivity.class);
            intent.putExtra("selected_hazard", hazard);
            startActivity(intent);
        });
        rvHazards.setAdapter(adapter);

        fetchHazards();
    }

    private void fetchHazards() {
        progressBar.setVisibility(View.VISIBLE);
        String url = getString(R.string.url_get_hazards);

        RequestQueue queue = Volley.newRequestQueue(this);
        StringRequest stringRequest = new StringRequest(Request.Method.GET, url,
                response -> {
                    android.util.Log.d("HazardListActivity", "Raw Response: " + response);
                    progressBar.setVisibility(View.GONE);
                    hazardList.clear();
                    
                    if (response.trim().isEmpty()) {
                        tvEmpty.setVisibility(View.VISIBLE);
                        return;
                    }

                    try {
                        JSONArray array = new JSONArray(response);
                        for (int i = 0; i < array.length(); i++) {
                            JSONObject obj = array.getJSONObject(i);
                            hazardList.add(new Hazard(
                                    obj.getString("user_name"),
                                    obj.getString("description"),
                                    obj.getString("category"),
                                    obj.optString("hazard_detail", "N/A"),
                                    obj.getDouble("latitude"),
                                    obj.getDouble("longitude"),
                                    obj.getString("timestamp"),
                                    obj.optString("marker_url", "")
                            ));
                        }
                        adapter.notifyDataSetChanged();
                        if (hazardList.isEmpty()) {
                            tvEmpty.setVisibility(View.VISIBLE);
                        } else {
                            tvEmpty.setVisibility(View.GONE);
                        }
                    } catch (JSONException e) {
                        android.util.Log.e("HazardListActivity", "JSON Error: " + e.getMessage());
                        Toast.makeText(this, "Invalid Data: " + response, Toast.LENGTH_LONG).show();
                    }
                },
                error -> {
                    progressBar.setVisibility(View.GONE);
                    String message = "Failed to fetch hazards. URL: " + url;
                    if (error.networkResponse != null) {
                        message += "\nStatus: " + error.networkResponse.statusCode;
                    } else if (error instanceof com.android.volley.NoConnectionError) {
                        message += "\nServer Unreachable. Check Hotspot/IP.";
                    } else if (error instanceof com.android.volley.TimeoutError) {
                        message += "\nConnection Timeout.";
                    }
                    android.util.Log.e("HazardListActivity", "Volley Error: " + message);
                    Toast.makeText(this, message, Toast.LENGTH_LONG).show();
                }
        );

        stringRequest.setRetryPolicy(new com.android.volley.DefaultRetryPolicy(
                15000,
                com.android.volley.DefaultRetryPolicy.DEFAULT_MAX_RETRIES,
                com.android.volley.DefaultRetryPolicy.DEFAULT_BACKOFF_MULT));

        queue.add(stringRequest);
    }
}
