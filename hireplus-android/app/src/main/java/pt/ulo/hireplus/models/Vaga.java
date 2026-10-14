package pt.ulo.hireplus.models;

import org.json.JSONObject;

public class Vaga {
    private int id;
    private String titulo;
    private String descricao;
    private String localizacao;
    private String salario;
    private int empresaId;
    private int categoriaId;

    // Конструктор
    public Vaga(int id, String titulo, String descricao, String localizacao, String salario, int empresaId, int categoriaId) {
        this.id = id;
        this.titulo = titulo;
        this.descricao = descricao;
        this.localizacao = localizacao;
        this.salario = salario;
        this.empresaId = empresaId;
        this.categoriaId = categoriaId;
    }

    // metodo pratico para dar parse do objeto JSON da resposta do server (Volley)
    public static Vaga fromJson(JSONObject json) {
        return new Vaga(
                json.optInt("id", 0),
                json.optString("titulo", "Sem título"),
                json.optString("descricao", ""),
                json.optString("localizacao", "Não especificada"),
                json.optString("salario", "A combinar"),
                json.optInt("empresa_id", 0),
                json.optInt("categoria_id", 0)
        );
    }

    // para aprecer info no ecra
    public int getId() { return id; }
    public String getTitulo() { return titulo; }
    public String getDescricao() { return descricao; }
    public String getLocalizacao() { return localizacao; }
    public String getSalario() { return salario; }
    public int getEmpresaId() { return empresaId; }
    public int getCategoriaId() { return categoriaId; }

    // Seters
    public void setId(int id) { this.id = id; }
    public void setTitulo(String titulo) { this.titulo = titulo; }
    public void setDescricao(String descricao) { this.descricao = descricao; }
    public void setLocalizacao(String localizacao) { this.localizacao = localizacao; }
    public void setSalario(String salario) { this.salario = salario; }
    public void setEmpresaId(int empresaId) { this.empresaId = empresaId; }
    public void setCategoriaId(int categoriaId) { this.categoriaId = categoriaId; }
}