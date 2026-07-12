package com.example.maps;

import android.content.Intent;
import android.os.Bundle;
import android.widget.Button;

import androidx.activity.EdgeToEdge;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.google.android.material.appbar.MaterialToolbar;

public class MainActivity extends BaseActivity {

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        EdgeToEdge.enable(this);
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        // Fix overlap with status bar and navigation bar
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            
            // Only apply top padding to the AppBar so it sits below the status bar
            findViewById(R.id.appBarLayout).setPadding(0, systemBars.top, 0, 0);
            
            // Apply bottom padding to the root to avoid navigation bar overlap for the footer
            v.setPadding(systemBars.left, 0, systemBars.right, systemBars.bottom);

            return insets;
        });

        MaterialToolbar topAppBar = findViewById(R.id.topAppBar);
        topAppBar.setOnMenuItemClickListener(item -> {
            int itemId = item.getItemId();
            if (itemId == R.id.menu_settings) {
                startActivity(new Intent(this, SettingsActivity.class));
                return true;
            } else if (itemId == R.id.menu_about) {
                startActivity(new Intent(this, AboutActivity.class));
                return true;
            }
            return false;
        });

        Button btnViewMap = findViewById(R.id.btnViewMap);
        Button btnReportHazard = findViewById(R.id.btnReportHazard);
        Button btnViewList = findViewById(R.id.btnViewList);

        btnViewMap.setOnClickListener(v -> {
            Intent intent = new Intent(this, MapsActivity.class);
            startActivity(intent);
        });

        btnViewList.setOnClickListener(v -> {
            Intent intent = new Intent(this, HazardListActivity.class);
            startActivity(intent);
        });

        btnReportHazard.setOnClickListener(v -> {
            Intent intent = new Intent(this, ReportActivity.class);
            startActivity(intent);
        });
    }
}
