import sys
import json
import pandas as pd
import numpy as np
import joblib
import warnings

# Mengabaikan warning bawaan scikit-learn agar output JSON tetap bersih
warnings.filterwarnings('ignore')

def jalankan_prediksi(nama_obat, tgl_mulai_str, riwayat_7_hari):
    try:
        # 1. Load Model dan Daftar Kolom
        model_rf = joblib.load('model_rf.pkl')
        kolom_fitur = joblib.load('kolom_fitur.pkl')
        
        # 2. Persiapan Waktu Prediksi (30 Hari ke depan)
        tgl_mulai = pd.to_datetime(tgl_mulai_str)
        waktu_prediksi = [tgl_mulai + pd.Timedelta(days=i) for i in range(30)]
        
        # 3. Buffer Riwayat 
        # Ini akan menampung 7 hari riwayat asli dari Laravel, 
        # lalu terus bertambah dengan hasil prediksi harian yang baru
        history = list(riwayat_7_hari) 
        
        hasil_prediksi = []
        
        # 4. Looping Prediksi (Recursive Forecasting)
        for tgl in waktu_prediksi:
            # Siapkan dataframe 1 baris untuk hari tersebut
            df_temp = pd.DataFrame({'tanggal': [tgl], 'nama_obat': [nama_obat]})
            
            # Ekstraksi Fitur Kalender
            df_temp['hari_dalam_minggu'] = df_temp['tanggal'].dt.dayofweek
            df_temp['bulan'] = df_temp['tanggal'].dt.month
            df_temp['is_weekend'] = df_temp['hari_dalam_minggu'].apply(lambda x: 1 if x >= 5 else 0)
            
            # Hitung Fitur Lag & Rolling dari memori history terakhir
            df_temp['penjualan_h_min_1'] = history[-1]
            df_temp['penjualan_h_min_7'] = history[-7]
            df_temp['rata_rata_7_hari'] = np.mean(history[-7:])
            
            # Encoding nama obat
            df_temp = pd.get_dummies(df_temp, columns=['nama_obat'])
            
            # Selaraskan jumlah kolom agar PERSIS dengan saat training (menggunakan kolom_fitur.pkl)
            for col in kolom_fitur:
                if col not in df_temp.columns:
                    df_temp[col] = 0
            
            # Urutkan posisi kolom
            X_input = df_temp[kolom_fitur] 
            
            # Lakukan Prediksi
            pred = model_rf.predict(X_input)[0]
            pred_bulat = int(np.round(pred))
            
            # Cegah hasil minus (karena penjualan tidak mungkin negatif)
            if pred_bulat < 0: 
                pred_bulat = 0 
            
            # Simpan hasil tebakan harian
            hasil_prediksi.append({
                "tanggal": tgl.strftime("%Y-%m-%d"),
                "prediksi": pred_bulat
            })
            
            # Masukkan hasil tebakan ini ke dalam list history sebagai pijakan menebak hari esoknya
            history.append(pred_bulat)
            
        # 5. Format Output Akhir (Agregasi Bulanan)
        total_sebulan = sum([x['prediksi'] for x in hasil_prediksi])
        
        # Kembalikan dalam format JSON murni agar mudah di-decode oleh PHP/Laravel
        return json.dumps({
            "status": "success",
            "obat": nama_obat,
            "total_prediksi_30_hari": total_sebulan,
            "rincian": hasil_prediksi
        })
        
    except Exception as e:
        return json.dumps({"status": "error", "message": str(e)})


# ==========================================
# BLOK PENERIMA REQUEST DARI LARAVEL
# ==========================================
if __name__ == "__main__":
    # Script ini mengharapkan 3 argumen dari terminal: 
    # 1: Nama Obat, 2: Tanggal Mulai Prediksi, 3: Array JSON 7 penjualan terakhir
    if len(sys.argv) > 3:
        obat_input = sys.argv[1]
        tgl_input = sys.argv[2]
        # Mengubah string "[1,5,0,2...]" dari terminal menjadi array Python
        riwayat_input = json.loads(sys.argv[3]) 
        
        hasil_json = jalankan_prediksi(obat_input, tgl_input, riwayat_input)
        print(hasil_json)
    else:
        print(json.dumps({"status": "error", "message": "Argumen kurang lengkap. Format: python predict_all.py [Obat] [Tanggal] [Riwayat]"}))