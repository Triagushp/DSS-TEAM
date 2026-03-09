import pymysql
import joblib
import sys
import os
import re

from Sastrawi.StopWordRemover.StopWordRemoverFactory import StopWordRemoverFactory
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory


# ======================
# STOPWORD
# ======================
factory = StopWordRemoverFactory()
stopwords = set(factory.get_stop_words())

stopwords.discard('tidak')
stopwords.discard('bukan')
stopwords.discard('kurang')


# ======================
# STEMMER
# ======================
stem_factory = StemmerFactory()
stemmer = stem_factory.create_stemmer()


# ======================
# NORMALISASI
# ======================
normalisasi = {
    "gk": "tidak",
    "ga": "tidak",
    "gak": "tidak",
    "nggak": "tidak",
    "bgt": "banget",
    "bgus": "bagus",
    "mantapp": "mantap",
    "produkny": "produk",
    "barangny": "barang"
}


# ======================
# PREPROCESSING
# ======================
def preprocess_text(text):

    text = text.lower()

    text = re.sub(r'http\S+', '', text)
    text = re.sub(r'\d+', '', text)
    text = re.sub(r'[^\w\s]', '', text)

    text = re.sub(r'(.)\1+', r'\1', text)

    tokens = text.split()

    tokens = [normalisasi[word] if word in normalisasi else word for word in tokens]

    tokens = [word for word in tokens if word not in stopwords]

    tokens = [stemmer.stem(word) for word in tokens]

    return " ".join(tokens)


# ======================
# CEK ARGUMENT
# ======================
if len(sys.argv) < 2:
    print("Model tidak dipilih (svm / nbc)")
    sys.exit()

model_type = sys.argv[1]


# ======================
# PATH
# ======================
BASE_DIR = os.path.dirname(os.path.abspath(__file__))


# ======================
# DATABASE
# ======================
conn = pymysql.connect(
    host='127.0.0.1',
    user='root',
    password='',
    database='klasifikasi_komentar',
    charset='utf8mb4'
)

cursor = conn.cursor()


# ======================
# LOAD MODEL
# ======================
vectorizer = joblib.load(os.path.join(BASE_DIR, "vectorizer.pkl"))

if model_type == "svm":

    model = joblib.load(os.path.join(BASE_DIR, "model_svm.pkl"))
    kolom_prediksi = "prediksi_svm"

elif model_type == "nbc":

    model = joblib.load(os.path.join(BASE_DIR, "model_nbc.pkl"))
    kolom_prediksi = "prediksi_nbc"

else:
    print("Model tidak valid")
    sys.exit()


# ======================
# AMBIL DATA TESTING
# ======================
cursor.execute("SELECT id, komentar, label FROM data_testing WHERE jenis_data='testing'")
rows = cursor.fetchall()

total = len(rows)

if total == 0:
    print("Tidak ada data testing")
    sys.exit()

print("Total data:", total)


# ======================
# PISAHKAN DATA
# ======================
ids = []
komentar_list = []
labels = []

for row in rows:

    ids.append(row[0])
    komentar_list.append(row[1])
    labels.append(row[2])


# ======================
# PREPROCESSING SEKALIGUS
# ======================
komentar_bersih = [preprocess_text(k) for k in komentar_list]


# ======================
# TFIDF SEKALIGUS
# ======================
X = vectorizer.transform(komentar_bersih)


# ======================
# PREDIKSI SEKALIGUS
# ======================
prediksi = model.predict(X)


# ======================
# HITUNG AKURASI
# ======================
benar = 0

for i in range(total):

    if labels[i] and prediksi[i] == labels[i]:
        benar += 1

akurasi = (benar / total) * 100


# ======================
# UPDATE DATABASE
# ======================
update_data = []

for i in range(total):

    update_data.append((prediksi[i], ids[i]))

cursor.executemany(
    f"UPDATE data_testing SET {kolom_prediksi}=%s WHERE id=%s",
    update_data
)

conn.commit()


# ======================
# HASIL
# ======================
print("Benar :", benar)
print("Total :", total)
print("Akurasi :", round(akurasi,2), "%")

conn.close()