
package com.example.perfumestore.modelo;

public class Perfume {

    private int id;
    private String nome;
    private String marca;
    private String descricao;
    private double preco;
    private int volume;

    public Perfume(int id, String nome, String marca,
                   String descricao, double preco, int volume) {

        this.id = id;
        this.nome = nome;
        this.marca = marca;
        this.descricao = descricao;
        this.preco = preco;
        this.volume = volume;
    }

    public int getId() {
        return id;
    }

    public String getNome() {
        return nome;
    }

    public String getMarca() {
        return marca;
    }

    public String getDescricao() {
        return descricao;
    }

    public double getPreco() {
        return preco;
    }

    public int getVolume() {
        return volume;
    }

    public void setId(int id) {
        this.id = id;
    }

    public void setNome(String nome) {
        this.nome = nome;
    }

    public void setMarca(String marca) {
        this.marca = marca;
    }

    public void setDescricao(String descricao) {
        this.descricao = descricao;
    }

    public void setPreco(double preco) {
        this.preco = preco;
    }

    public void setVolume(int volume) {
        this.volume = volume;
    }
}
