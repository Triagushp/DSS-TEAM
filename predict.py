import sys
import joblib

# ==============================
# CEK ARGUMENT
# ==============================
if len(sys.argv) < 3:
    print("netral")
    sys.exit()

model_type = sys.argv[1]   # svm / nbc
text = sys.argv[2]

# ==============================
# LOAD MODEL & VECTORIZER
# ==============================
try:
    vectorizer = joblib.load("vectorizer.pkl")

    if model_type == "svm":
        model = joblib.load("model_svm.pkl")
    elif model_type == "nbc":
        model = joblib.load("model_nbc.pkl")
    else:
        print("netral")
        sys.exit()

except:
    print("netral")
    sys.exit()

# ==============================
# TRANSFORM TEXT
# ==============================
try:
    text_vector = vectorizer.transform([text])
    prediction = model.predict(text_vector)[0]
    print(prediction)

except:
    print("netral")