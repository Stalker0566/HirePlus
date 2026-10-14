package pt.ulo.hireplus.adapters;

import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import java.util.List;

import pt.ulo.hireplus.R;
import pt.ulo.hireplus.models.Vaga;

public class VagaAdapter extends RecyclerView.Adapter<VagaAdapter.VagaViewHolder> {

    private Context context;
    private List<Vaga> vagaList;

    public VagaAdapter(Context context, List<Vaga> vagaList) {
        this.context = context;
        this.vagaList = vagaList;
    }

    @NonNull
    @Override
    public VagaViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_vaga, parent, false);
        return new VagaViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull VagaViewHolder holder, int position) {
        Vaga vaga = vagaList.get(position);
        holder.tvTitulo.setText(vaga.getTitulo());
        holder.tvLocalizacao.setText("📍 " + vaga.getLocalizacao());
        holder.tvSalario.setText("💶 " + vaga.getSalario());
    }

    @Override
    public int getItemCount() {
        return vagaList.size();
    }

    public static class VagaViewHolder extends RecyclerView.ViewHolder {
        TextView tvTitulo, tvLocalizacao, tvSalario;

        public VagaViewHolder(@NonNull View itemView) {
            super(itemView);
            tvTitulo = itemView.findViewById(R.id.tvTitulo);
            tvLocalizacao = itemView.findViewById(R.id.tvLocalizacao);
            tvSalario = itemView.findViewById(R.id.tvSalario);
        }
    }
}