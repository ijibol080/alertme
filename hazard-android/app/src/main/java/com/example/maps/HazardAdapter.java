package com.example.maps;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.core.content.ContextCompat;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;

import java.util.List;

public class HazardAdapter extends RecyclerView.Adapter<HazardAdapter.HazardViewHolder> {

    private List<Hazard> hazardList;
    private OnItemClickListener listener;

    public interface OnItemClickListener {
        void onItemClick(Hazard hazard);
    }

    public HazardAdapter(List<Hazard> hazardList, OnItemClickListener listener) {
        this.hazardList = hazardList;
        this.listener = listener;
    }

    @NonNull
    @Override
    public HazardViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(parent.getContext()).inflate(R.layout.item_hazard, parent, false);
        return new HazardViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull HazardViewHolder holder, int position) {
        Hazard hazard = hazardList.get(position);
        holder.tvCategory.setText(hazard.getCategory());
        holder.tvTimestamp.setText(hazard.getTimestamp());
        holder.tvDetail.setText(hazard.getHazardDetail());
        holder.tvDescription.setText(hazard.getDescription());
        
        // Use a cleaner way to display the reporter name
        String reporterText = "By: " + hazard.getUserName();
        holder.tvReporter.setText(reporterText);

        // Set color based on category to match Map Markers
        int colorRes;
        switch (hazard.getCategory()) {
            case "Road Hazards":
                colorRes = R.color.road_hazard; // Orange
                break;
            case "Environmental Hazards":
                colorRes = R.color.env_hazard; // Cyan
                break;
            case "Building Hazards":
                colorRes = R.color.build_hazard; // Magenta
                break;
            default:
                colorRes = R.color.default_hazard; // Violet
                break;
        }
        
        int color = ContextCompat.getColor(holder.itemView.getContext(), colorRes);
        holder.tvCategory.setTextColor(color);
        holder.viewIndicator.setBackgroundColor(color);

        // Load dynamic icon if available
        if (hazard.getMarkerUrl() != null && !hazard.getMarkerUrl().isEmpty()) {
            Glide.with(holder.itemView.getContext())
                    .load(hazard.getMarkerUrl())
                    .override(100, 100)
                    .placeholder(android.R.drawable.ic_dialog_alert)
                    .into(holder.ivIcon);
        } else {
            holder.ivIcon.setImageResource(android.R.drawable.ic_dialog_alert);
            holder.ivIcon.setColorFilter(color);
        }

        holder.itemView.setOnClickListener(v -> listener.onItemClick(hazard));
    }

    @Override
    public int getItemCount() {
        return hazardList.size();
    }

    public static class HazardViewHolder extends RecyclerView.ViewHolder {
        TextView tvCategory, tvTimestamp, tvDetail, tvDescription, tvReporter;
        ImageView ivIcon;
        View viewIndicator;

        public HazardViewHolder(@NonNull View itemView) {
            super(itemView);
            tvCategory = itemView.findViewById(R.id.tvHazardCategory);
            tvTimestamp = itemView.findViewById(R.id.tvHazardTimestamp);
            tvDetail = itemView.findViewById(R.id.tvHazardDetail);
            tvDescription = itemView.findViewById(R.id.tvHazardDescription);
            tvReporter = itemView.findViewById(R.id.tvReporterName);
            ivIcon = itemView.findViewById(R.id.ivHazardIcon);
            viewIndicator = itemView.findViewById(R.id.viewIndicator);
        }
    }
}
