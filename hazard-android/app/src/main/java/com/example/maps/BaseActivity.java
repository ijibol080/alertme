package com.example.maps;

import android.content.Context;
import android.content.SharedPreferences;
import android.content.res.Configuration;
import android.os.Bundle;

import androidx.annotation.Nullable;
import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.app.AppCompatDelegate;

public class BaseActivity extends AppCompatActivity {

    private int currentThemeMode;
    private int currentFontSizeProgress;

    @Override
    protected void onCreate(@Nullable Bundle savedInstanceState) {
        SharedPreferences prefs = getSharedPreferences("AppSettings", Context.MODE_PRIVATE);
        currentThemeMode = prefs.getInt("ThemeMode", AppCompatDelegate.MODE_NIGHT_FOLLOW_SYSTEM);
        currentFontSizeProgress = prefs.getInt("FontSizeProgress", 1);
        
        getDelegate().setLocalNightMode(currentThemeMode);
        super.onCreate(savedInstanceState);
    }

    @Override
    protected void onResume() {
        super.onResume();
        SharedPreferences prefs = getSharedPreferences("AppSettings", Context.MODE_PRIVATE);
        int themeMode = prefs.getInt("ThemeMode", AppCompatDelegate.MODE_NIGHT_FOLLOW_SYSTEM);
        int fontSizeProgress = prefs.getInt("FontSizeProgress", 1);
        
        if (themeMode != currentThemeMode || fontSizeProgress != currentFontSizeProgress) {
            recreate();
        }
    }

    @Override
    protected void attachBaseContext(Context newBase) {
        SharedPreferences prefs = newBase.getSharedPreferences("AppSettings", Context.MODE_PRIVATE);
        int fontSizeProgress = prefs.getInt("FontSizeProgress", 1);
        
        float appScale = 1.0f;
        if (fontSizeProgress == 0) appScale = 0.85f;
        else if (fontSizeProgress == 2) appScale = 1.15f;

        Configuration configuration = new Configuration(newBase.getResources().getConfiguration());
        configuration.fontScale = appScale;

        Context context = newBase.createConfigurationContext(configuration);
        super.attachBaseContext(context);
    }
}
