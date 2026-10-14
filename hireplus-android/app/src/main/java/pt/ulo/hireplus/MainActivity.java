package pt.ulo.hireplus;

import android.os.Bundle;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.android.volley.Request;
import com.android.volley.toolbox.JsonArrayRequest;

import org.json.JSONObject;

import java.util.ArrayList;
import java.util.List;

import pt.ulo.hireplus.adapters.VagaAdapter;
import pt.ulo.hireplus.models.Vaga;
import pt.ulo.hireplus.network.VolleySingleton;
import pt.ulo.hireplus.utils.ApiConfig;

public class MainActivity extends AppCompatActivity {

    private RecyclerView rvVagas;
    private VagaAdapter adapter;
    private List<Vaga> listaVagas;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_main);

        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left + 32, systemBars.top + 32, systemBars.right + 32, systemBars.bottom + 32);
            return insets;
        });


        rvVagas = findViewById(R.id.rvVagas);
        rvVagas.setLayoutManager(new LinearLayoutManager(this));


        listaVagas = new ArrayList<>();
        adapter = new VagaAdapter(this, listaVagas);
        rvVagas.setAdapter(adapter);


        carregarVagas();
    }

    private void carregarVagas() {
        JsonArrayRequest request = new JsonArrayRequest(
                Request.Method.GET,
                ApiConfig.URL_VAGAS,
                null,
                response -> {
                    listaVagas.clear();
                    for (int i = 0; i < response.length(); i++) {
                        JSONObject obj = response.optJSONObject(i);
                        if (obj != null) {
                            listaVagas.add(Vaga.fromJson(obj));
                        }
                    }
                    adapter.notifyDataSetChanged();
                },
                error -> Toast.makeText(this, "Erro ao ligar ao servidor: " + error.getMessage(), Toast.LENGTH_LONG).show()
        );


        VolleySingleton.getInstance(this).addToRequestQueue(request);
    }
}