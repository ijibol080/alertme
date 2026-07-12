package com.example.maps;

import android.content.Context;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.widget.SeekBar;
import android.widget.TextView;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatDelegate;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.google.android.material.button.MaterialButton;
import com.google.android.material.button.MaterialButtonToggleGroup;

public class SettingsActivity extends BaseActivity {

    private SharedPreferences sharedPreferences;
    private MaterialButtonToggleGroup toggleTheme;
    private SeekBar seekBarFontSize;
    private TextView tvFontSizePreview;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        EdgeToEdge.enable(this);
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_settings);

        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.settings_root), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            
            // Apply top padding to AppBarLayout
            findViewById(R.id.appBarLayout).setPadding(0, systemBars.top, 0, 0);
            
            // Apply bottom padding to the content container
            findViewById(R.id.settings_content).setPadding(24, 24, 24, systemBars.bottom + 24);
            
            return insets;
        });

        com.google.android.material.appbar.MaterialToolbar topAppBar = findViewById(R.id.topAppBar);
        topAppBar.setNavigationOnClickListener(v -> onBackPressed());

        sharedPreferences = getSharedPreferences("AppSettings", MODE_PRIVATE);

        toggleTheme = findViewById(R.id.toggleTheme);
        seekBarFontSize = findViewById(R.id.seekBarFontSize);
        tvFontSizePreview = findViewById(R.id.tvFontSizePreview);
        MaterialButton btnApply = findViewById(R.id.btnApplySettings);

        // Load saved theme
        int themeMode = sharedPreferences.getInt("ThemeMode", AppCompatDelegate.MODE_NIGHT_FOLLOW_SYSTEM);
        if (themeMode == AppCompatDelegate.MODE_NIGHT_NO) {
            toggleTheme.check(R.id.btnLightTheme);
        } else if (themeMode == AppCompatDelegate.MODE_NIGHT_YES) {
            toggleTheme.check(R.id.btnDarkTheme);
        } else {
            toggleTheme.check(R.id.btnSystemTheme);
        }

        // Load saved font size
        int fontSizeProgress = sharedPreferences.getInt("FontSizeProgress", 1);
        seekBarFontSize.setProgress(fontSizeProgress);
        updateFontSizePreview(fontSizeProgress);

        seekBarFontSize.setOnSeekBarChangeListener(new SeekBar.OnSeekBarChangeListener() {
            @Override
            public void onProgressChanged(SeekBar seekBar, int progress, boolean fromUser) {
                updateFontSizePreview(progress);
            }

            @Override
            public void onStartTrackingTouch(SeekBar seekBar) {}

            @Override
            public void onStopTrackingTouch(SeekBar seekBar) {}
        });

        btnApply.setOnClickListener(v -> {
            saveSettings();
            // Recreate to apply the new local settings immediately
            recreate(); 
        });
    }

    private void updateFontSizePreview(int progress) {
        float scale = 1.0f;
        String label = getString(R.string.font_normal);
        if (progress == 0) {
            scale = 0.85f;
            label = getString(R.string.font_small);
        } else if (progress == 2) {
            scale = 1.15f;
            label = getString(R.string.font_large);
        }
        
        // Preview relative to base
        tvFontSizePreview.setTextSize(16 * scale); 
        tvFontSizePreview.setText(getString(R.string.font_size_preview, label));
    }

    private void saveSettings() {
        int checkedId = toggleTheme.getCheckedButtonId();
        int themeMode;
        if (checkedId == R.id.btnLightTheme) {
            themeMode = AppCompatDelegate.MODE_NIGHT_NO;
        } else if (checkedId == R.id.btnDarkTheme) {
            themeMode = AppCompatDelegate.MODE_NIGHT_YES;
        } else {
            themeMode = AppCompatDelegate.MODE_NIGHT_FOLLOW_SYSTEM;
        }

        int fontSizeProgress = seekBarFontSize.getProgress();

        sharedPreferences.edit()
                .putInt("ThemeMode", themeMode)
                .putInt("FontSizeProgress", fontSizeProgress)
                .apply();

        // Apply globally
        AppCompatDelegate.setDefaultNightMode(themeMode);
    }
}
