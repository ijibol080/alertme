package com.example.maps;

import java.io.Serializable;

public class Hazard implements Serializable {
    private String userName;
    private String description;
    private String category;
    private String hazardDetail;
    private double latitude;
    private double longitude;
    private String timestamp;
    private String markerUrl;

    public Hazard(String userName, String description, String category, String hazardDetail, double latitude, double longitude, String timestamp, String markerUrl) {
        this.userName = userName;
        this.description = description;
        this.category = category;
        this.hazardDetail = hazardDetail;
        this.latitude = latitude;
        this.longitude = longitude;
        this.timestamp = timestamp;
        this.markerUrl = markerUrl;
    }

    public String getUserName() { return userName; }
    public String getDescription() { return description; }
    public String getCategory() { return category; }
    public String getHazardDetail() { return hazardDetail; }
    public double getLatitude() { return latitude; }
    public double getLongitude() { return longitude; }
    public String getTimestamp() { return timestamp; }
    public String getMarkerUrl() { return markerUrl; }
}
