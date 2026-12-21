package com.example.perfumestore.modelo;

import java.util.ArrayList;

public class SingletonGestorPerfumes {

    private ArrayList<Perfume> perfumes;
    public SingletonGestorPerfumes() {

        perfumes = new ArrayList<>();

        gerarPerfumes();

    }
    private void gerarPerfumes() {
        perfumes.add(new Perfume(
                1,
                "Sauvage",
                "Dior",
                "Perfume masculino com notas frescas e amadeiradas.",
                89.99,
                100
        ));

        perfumes.add(new Perfume(
                2,
                "Acqua di Giò",
                "Giorgio Armani",
                "Perfume masculino com aroma fresco e marinho.",
                74.50,
                100
        ));

        perfumes.add(new Perfume(
                3,
                "Bleu de Chanel",
                "Chanel",
                "Perfume elegante com notas cítricas, amadeiradas e aromáticas.",
                99.90,
                100
        ));

        perfumes.add(new Perfume(
                4,
                "La Vie Est Belle",
                "Lancôme",
                "Perfume feminino com notas doces e florais.",
                82.50,
                75
        ));

        perfumes.add(new Perfume(
                5,
                "One Million",
                "Rabanne",
                "Perfume masculino com notas especiadas, doces e amadeiradas.",
                69.90,
                100
        ));
        perfumes.add(new Perfume(
                6,
                "Good Girl",
                "Carolina Herrera",
                "Perfume feminino com notas florais, doces e intensas.",
                91.50,
                80
        ));

        perfumes.add(new Perfume(
                7,
                "Eros",
                "Versace",
                "Perfume masculino com notas frescas, aromáticas e orientais.",
                78.90,
                100
        ));
        perfumes.add(new Perfume(
                8,
                "Black Opium",
                "Yves Saint Laurent",
                "Perfume feminino com notas de café, baunilha e flores brancas.",
                86.90,
                90
        ));

        perfumes.add(new Perfume(
                9,
                "Invictus",
                "Rabanne",
                "Perfume masculino com notas frescas, aquáticas e amadeiradas.",
                72.90,
                100
        ));

        perfumes.add(new Perfume(
                10,
                "Libre",
                "Yves Saint Laurent",
                "Perfume feminino com notas de lavanda, flor de laranjeira e baunilha.",
                95.00,
                90
        ));
    }

    public ArrayList<Perfume> getPerfumes() {
        return perfumes;
    }

    public Perfume getPerfume(int id) {

        for (Perfume perfume : perfumes) {

            if (perfume.getId() == id) {
                return perfume;
            }
        }

        return null;
    }

}