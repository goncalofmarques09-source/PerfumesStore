package com.example.perfumestore;

import androidx.fragment.app.Fragment;
import com.example.perfumestore.databinding.FragmentListaPerfumesBinding;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import androidx.recyclerview.widget.LinearLayoutManager;
import com.example.perfumestore.adaptadores.ListaRecyclerAdaptador;
import com.example.perfumestore.modelo.SingletonGestorPerfumes;
import com.example.perfumestore.modelo.Perfume;
import java.util.ArrayList;

public class ListaPerfumesFragment extends Fragment {
    private FragmentListaPerfumesBinding binding;

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {

        binding = FragmentListaPerfumesBinding.inflate(inflater, container, false);
        SingletonGestorPerfumes gestor = new SingletonGestorPerfumes();

        ArrayList<Perfume> listaPerfumes = gestor.getPerfumes();
        ListaRecyclerAdaptador adaptador = new ListaRecyclerAdaptador(listaPerfumes, new ListaRecyclerAdaptador.OnPerfumeClickListener() {
            @Override
            public void onPerfumeClick(Perfume perfume) {

            }
        });

        binding.rvPerfumes.setLayoutManager(new LinearLayoutManager(requireContext()));
        binding.rvPerfumes.setAdapter(adaptador);

        return binding.getRoot();
    }
}