import pandas as pd
import joblib
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.svm import LinearSVC
from sklearn.naive_bayes import MultinomialNB
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score

# ======================
# LOAD DATA
# ======================
data = pd.read_excel("Data 3 Telah dilabelling.xlsx")

# Bersihkan nama kolom
data.columns = data.columns.str.strip().str.lower()

print("Kolom ditemukan:", data.columns)

# Hapus baris yang kosong di komentar atau label
data = data.dropna(subset=['komentar', 'label'])

# Pastikan komentar bertipe string
data['komentar'] = data['komentar'].astype(str)
data['label'] = data['label'].astype(str)

print("Jumlah data setelah dibersihkan:", len(data))

X = data['komentar']
y = data['label']

# ======================
# TF-IDF
# ======================
vectorizer = TfidfVectorizer()
X_tfidf = vectorizer.fit_transform(X)

# ======================
# SPLIT DATA
# ======================
X_train, X_test, y_train, y_test = train_test_split(
    X_tfidf, y, test_size=0.2, random_state=42
)

# ======================
# TRAIN SVM
# ======================
model_svm = LinearSVC()
model_svm.fit(X_train, y_train)

# ======================
# TRAIN NBC
# ======================
model_nbc = MultinomialNB()
model_nbc.fit(X_train, y_train)

# ======================
# EVALUASI
# ======================
pred_svm = model_svm.predict(X_test)
pred_nbc = model_nbc.predict(X_test)

print("Akurasi SVM :", accuracy_score(y_test, pred_svm))
print("Akurasi NBC :", accuracy_score(y_test, pred_nbc))

# ======================
# SAVE MODEL
# ======================
joblib.dump(vectorizer, "vectorizer.pkl")
joblib.dump(model_svm, "model_svm.pkl")
joblib.dump(model_nbc, "model_nbc.pkl")

print("Training selesai dan model berhasil disimpan!")