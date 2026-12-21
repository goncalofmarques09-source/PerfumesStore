
package com.example.perfumestore.adaptadores;

import androidx.recyclerview.widget.RecyclerView;

import com.example.perfumestore.databinding.ItemListaPerfumeBinding;

import android.view.LayoutInflater;
import android.view.ViewGroup;

import com.example.perfumestore.modelo.Perfume;
import java.util.ArrayList;
import android.view.View;

public class ListaRecyclerAdaptador extends RecyclerView.Adapter<ListaRecyclerAdaptador.ItemViewHolder> {

    private ArrayList<Perfume> listaPerfumes;
    private OnPerfumeClickListener listener;

    public interface OnPerfumeClickListener {
        void onPerfumeClick(Perfume perfume);
    }

    public ListaRecyclerAdaptador(ArrayList<Perfume> listaPerfumes, OnPerfumeClickListener listener) {
        this.listaPerfumes = listaPerfumes;
        this.listener = listener;
    }

    public class ItemViewHolder extends RecyclerView.ViewHolder {

        private ItemListaPerfumeBinding binding;

        public ItemViewHolder(ItemListaPerfumeBinding binding) {
            super(binding.getRoot());
            this.binding = binding;
        }

        public void bind(Perfume perfume) {
            binding.tvNomePerfume.setText(perfume.getNome());
            binding.tvMarcaPerfume.setText(perfume.getMarca());
            binding.tvPrecoPerfume.setText(String.format("%.2f €", perfume.getPreco()));
            binding.getRoot().setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {
                    listener.onPerfumeClick(perfume);
                }
            });
        }
    }

    @Override
    public ItemViewHolder onCreateViewHolder(ViewGroup parent, int viewType) {

        ItemListaPerfumeBinding binding = ItemListaPerfumeBinding.inflate(
                LayoutInflater.from(parent.getContext()),
                parent,
                false
        );

        return new ItemViewHolder(binding);
    }

    @Override
    public void onBindViewHolder(ItemViewHolder holder, int position) {

        Perfume perfume = listaPerfumes.get(position);

        holder.bind(perfume);
    }

    @Override
    public int getItemCount() {
        return listaPerfumes.size();
    }
}
