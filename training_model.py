import pandas as pd
import pymysql
import joblib
import re

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.svm import LinearSVC
from sklearn.naive_bayes import MultinomialNB
from sklearn.metrics import accuracy_score, classification_report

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
# LOAD DATA
# ======================
conn = pymysql.connect(
    host="127.0.0.1",
    user="root",
    password="",
    database="klasifikasi_komentar",
    charset="utf8mb4"
)

query_train = """
SELECT komentar, label
FROM data_testing
WHERE jenis_data='training'
"""

query_test = """
SELECT komentar, label
FROM data_testing
WHERE jenis_data='testing'
"""

train = pd.read_sql(query_train, conn)
test = pd.read_sql(query_test, conn)

conn.close()

print("Jumlah Data Training :", len(train))
print("Jumlah Data Testing  :", len(test))


# ======================
# PREPROCESSING
# ======================
train['komentar'] = train['komentar'].astype(str).apply(preprocess_text)
test['komentar'] = test['komentar'].astype(str).apply(preprocess_text)

X_train = train['komentar']
y_train = train['label']

X_test = test['komentar']
y_test = test['label']


# ======================
# TF-IDF
# ======================
vectorizer = TfidfVectorizer(
    max_features=7000,
    ngram_range=(1,2),
    min_df=2,
    max_df=0.9,
    sublinear_tf=True
)

X_train_tfidf = vectorizer.fit_transform(X_train)
X_test_tfidf = vectorizer.transform(X_test)


# ======================
# MODEL SVM
# ======================
model_svm = LinearSVC(
    C=1.5,
    class_weight='balanced'
)

model_svm.fit(X_train_tfidf, y_train)


# ======================
# MODEL NAIVE BAYES
# ======================
model_nbc = MultinomialNB(alpha=0.3)

model_nbc.fit(X_train_tfidf, y_train)


# ======================
# PREDIKSI
# ======================
pred_svm = model_svm.predict(X_test_tfidf)
pred_nbc = model_nbc.predict(X_test_tfidf)


# ======================
# EVALUASI
# ======================
print("\n===== HASIL SVM =====")
print("Akurasi :", accuracy_score(y_test, pred_svm))
print(classification_report(y_test, pred_svm))

print("\n===== HASIL NAIVE BAYES =====")
print("Akurasi :", accuracy_score(y_test, pred_nbc))
print(classification_report(y_test, pred_nbc))


# ======================
# SIMPAN MODEL
# ======================
joblib.dump(vectorizer, "vectorizer.pkl")
joblib.dump(model_svm, "model_svm.pkl")
joblib.dump(model_nbc, "model_nbc.pkl")

print("\nTraining selesai dan model berhasil disimpan!")