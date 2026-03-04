import pymysql
import joblib
import sys

if len(sys.argv) < 2:
    print("Model tidak dipilih")
    sys.exit()

model_type = sys.argv[1]

conn = pymysql.connect(
    host='127.0.0.1',
    user='root',
    password='',
    database='klasifikasi_komentar',
    charset='utf8mb4'
)

cursor = conn.cursor()

vectorizer = joblib.load("vectorizer.pkl")

if model_type == "svm":
    model = joblib.load("model_svm.pkl")
    kolom_prediksi = "prediksi_svm"
elif model_type == "nbc":
    model = joblib.load("model_nbc.pkl")
    kolom_prediksi = "prediksi_nbc"
else:
    print("Model tidak valid")
    sys.exit()

cursor.execute("SELECT id, komentar, label FROM data_testing")
rows = cursor.fetchall()

total = len(rows)
benar = 0

if total == 0:
    print("Tidak ada data")
    sys.exit()

for row in rows:
    id_data = row[0]
    komentar = row[1]
    label = row[2]

    try:
        vec = vectorizer.transform([komentar])
        pred = model.predict(vec)[0]
    except Exception as e:
        pred = "netral"

    pred = str(pred).lower().strip()
    label = str(label).lower().strip()

    cursor.execute(
        f"UPDATE data_testing SET {kolom_prediksi}=%s WHERE id=%s",
        (pred, id_data)
    )

    if pred == label:
        benar += 1

conn.commit()

akurasi = (benar / total) * 100
print(round(akurasi, 2))

conn.close()