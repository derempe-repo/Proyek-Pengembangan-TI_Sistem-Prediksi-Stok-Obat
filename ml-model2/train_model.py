import pandas as pd
import numpy as np
import joblib
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error, mean_squared_error

# ==========================================
# 1. PERSIAPAN DATA & RE-INDEXING
# ==========================================
print("1. Membaca dan Memproses Data...")
df = pd.read_csv('penjualan_apotek_2024_2025.csv')
df['tanggal'] = pd.to_datetime(df['tanggal'])
df = df.set_index('tanggal')

# Re-indexing untuk memastikan setiap obat memiliki 731 hari penuh
df_lengkap = (
    df[['nama_obat', 'jumlah']]
    .groupby('nama_obat')['jumlah']
    .apply(lambda x: x.reindex(pd.date_range(start='2024-01-01', end='2025-12-31'), fill_value=0))
    .reset_index()
)
df_lengkap = df_lengkap.rename(columns={'level_1': 'tanggal'})

# ==========================================
# 2. FEATURE ENGINEERING
# ==========================================
print("2. Membuat Fitur Time Series...")
# Fitur Kalender
df_lengkap['hari_dalam_minggu'] = df_lengkap['tanggal'].dt.dayofweek
df_lengkap['bulan'] = df_lengkap['tanggal'].dt.month
df_lengkap['is_weekend'] = df_lengkap['hari_dalam_minggu'].apply(lambda x: 1 if x >= 5 else 0)

# Mengurutkan data sebelum membuat fitur Lag/Rolling
df_lengkap = df_lengkap.sort_values(by=['nama_obat', 'tanggal'])

# Fitur Lag (H-1 dan H-7)
df_lengkap['penjualan_h_min_1'] = df_lengkap.groupby('nama_obat')['jumlah'].shift(1)
df_lengkap['penjualan_h_min_7'] = df_lengkap.groupby('nama_obat')['jumlah'].shift(7)

# Fitur Rolling (Rata-rata 7 hari terakhir)
df_lengkap['rata_rata_7_hari'] = (
    df_lengkap.groupby('nama_obat')['jumlah']
    .transform(lambda x: x.rolling(window=7, min_periods=1).mean())
)

# Menghapus baris yang kosong (NaN) akibat proses shift(7)
df_siap = df_lengkap.dropna().reset_index(drop=True)

# ==========================================
# 3. ENCODING & SPLIT DATA TRAINING/TESTING
# ==========================================
print("3. Mempersiapkan Variabel Model...")
# Mengubah teks 'nama_obat' menjadi kolom biner (0/1)
df_model = pd.get_dummies(df_siap, columns=['nama_obat'])

# Menentukan batas waktu untuk data Test (Contoh: 3 bulan terakhir di 2025)
tanggal_split = '2025-10-01'

# Memisahkan data berdasarkan kronologi waktu
data_train = df_model[df_model['tanggal'] < tanggal_split]
data_test = df_model[df_model['tanggal'] >= tanggal_split]

# Mendefinisikan Fitur (X) dan Target/Label (y)
# Kita membuang kolom 'tanggal' dan 'jumlah' dari fitur X
kolom_fitur = [col for col in df_model.columns if col not in ['tanggal', 'jumlah']]

X_train = data_train[kolom_fitur]
y_train = data_train['jumlah']

X_test = data_test[kolom_fitur]
y_test = data_test['jumlah']

print(f"Total Data Training: {len(X_train)} baris")
print(f"Total Data Testing: {len(X_test)} baris")

# ==========================================
# 4. TRAINING MODEL RANDOM FOREST
# ==========================================
print("\n4. Memulai Training Model Random Forest...")
# n_estimators=100 berarti model menggunakan 100 'pohon' keputusan
model_rf = RandomForestRegressor(n_estimators=100, random_state=42)
model_rf.fit(X_train, y_train)
print("Training Selesai!")

# ==========================================
# 5. EVALUASI MODEL
# ==========================================
print("\n5. Hasil Evaluasi Prediksi pada Data Testing:")
# Memprediksi data test
prediksi = model_rf.predict(X_test)

# Menghitung Error
mae = mean_absolute_error(y_test, prediksi)
rmse = np.sqrt(mean_squared_error(y_test, prediksi))

print(f"MAE (Mean Absolute Error): {mae:.2f}")
print(f"RMSE (Root Mean Squared Error): {rmse:.2f}")

# (Opsional) Melihat pentingnya setiap fitur (Feature Importance)
print("\nFitur paling berpengaruh dalam prediksi:")
penting = pd.Series(model_rf.feature_importances_, index=kolom_fitur).sort_values(ascending=False)
print(penting.head())

# Tambahkan ini di bagian paling bawah script sebelumnya

# ==========================================
# 6. SIMULASI PREDIKSI 30 HARI & AGREGASI BULANAN
# ==========================================
print("\n6. Simulasi Prediksi Harian & Akumulasi Bulanan (Paracetamol, Oktober 2025):")

# Buat dataframe untuk merapikan hasil prediksi
# Karena sebelumnya kita menggunakan get_dummies, kita kembalikan dulu nama obatnya
kolom_obat = [col for col in X_test.columns if col.startswith('nama_obat_')]
hasil_df = data_test[['tanggal'] + kolom_obat].copy()
hasil_df['aktual'] = y_test.values
# Kita bulatkan hasil prediksi menjadi integer (karena obat tidak bisa dijual pecahan)
hasil_df['prediksi'] = np.round(prediksi).astype(int) 
hasil_df['nama_obat'] = hasil_df[kolom_obat].idxmax(axis=1).str.replace('nama_obat_', '')

# Filter data khusus Paracetamol di bulan Oktober 2025 (ambil 30 hari)
simulasi_oktober = hasil_df[
    (hasil_df['nama_obat'] == 'Paracetamol') & 
    (hasil_df['tanggal'].dt.month == 10) & 
    (hasil_df['tanggal'].dt.year == 2025)
].sort_values('tanggal').head(30)

# Cetak prediksi harian 1 - 30
print(simulasi_oktober[['tanggal', 'aktual', 'prediksi']].to_string(index=False))

# Agregasi (Total) Bulanan
total_aktual_bulanan = simulasi_oktober['aktual'].sum()
total_prediksi_bulanan = simulasi_oktober['prediksi'].sum()
selisih = abs(total_aktual_bulanan - total_prediksi_bulanan)

print("\n--- Ringkasan Agregasi Bulanan ---")
print(f"Total Aktual Terjual (30 Hari)  : {total_aktual_bulanan} pcs")
print(f"Total Prediksi Model (30 Hari)  : {total_prediksi_bulanan} pcs")
print(f"Selisih Error Prediksi Bulanan  : {selisih} pcs")


# ==========================================
# 7. MENYIMPAN MODEL (EXPORT KE .PKL) UNTUK PRODUKSI
# ==========================================
print("\n7. Proses Export Model ke File .pkl...")

# 1. Menyimpan Model Random Forest
# Menyimpan 'otak' model yang sudah dilatih agar tidak perlu training ulang
joblib.dump(model_rf, 'model_rf.pkl')
print(" - File 'model_rf.pkl' berhasil disimpan!")

# 2. Menyimpan Daftar Kolom Fitur (SANGAT PENTING)
# Mengapa ini penting? Saat script predict_all.py berjalan, urutan dan jumlah 
# kolom harus PERSIS SAMA 100% dengan saat proses training (termasuk urutan get_dummies).
joblib.dump(kolom_fitur, 'kolom_fitur.pkl')
print(" - File 'kolom_fitur.pkl' berhasil disimpan!")

print("\nSemua proses selesai!")