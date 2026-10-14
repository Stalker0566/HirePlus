package pt.ulo.hireplus.utils;

public class ApiConfig {
    // 10.0.2.2
    public static final String BASE_URL = "http://10.0.2.2/hireplus-web/backend/web/index.php?r=api/";

    // Endpoints
    public static final String URL_VAGAS = BASE_URL + "vaga";
    public static final String URL_LOGIN = BASE_URL + "auth/login";
    public static final String URL_CANDIDATURA = BASE_URL + "candidatura";
    public static final String URL_FAVORITO = BASE_URL + "favorito";
}