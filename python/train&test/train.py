import pandas as pd
from sklearn.neighbors import KNeighborsClassifier
from sklearn.preprocessing import StandardScaler
from sklearn.model_selection import train_test_split
from sklearn.metrics import (
    accuracy_score,
    classification_report,
    precision_score,
    recall_score,
    f1_score,
    confusion_matrix
)
import pickle
import os
import matplotlib.pyplot as plt

BASE_DIR = os.path.dirname(__file__)

DATA_PATH = os.path.join(BASE_DIR, "anemia.xls")
MODEL_PATH = os.path.join(BASE_DIR, "knn_model.pkl")

TRAIN_OUTPUT = os.path.join(BASE_DIR, "data_training.xlsx")
TEST_OUTPUT = os.path.join(BASE_DIR, "data_testing.xlsx")

DIAGRAM_SPLIT = os.path.join(BASE_DIR, "diagram_pembagian_data.png")
DIAGRAM_METRIK = os.path.join(BASE_DIR, "diagram_metrik_evaluasi.png")
DIAGRAM_CM = os.path.join(BASE_DIR, "confusion_matrix.png")

# Baca dataset
df = pd.read_excel(DATA_PATH, engine="xlrd")

# Tambahkan nomor urut asli
df.insert(0, "No_Urut_Asli", range(1, len(df) + 1))

# Fitur dan label
features = ["Gender", "Hemoglobin", "MCH", "MCHC", "MCV"]
classes = ["Tidak Anemia (0)", "Anemia (1)"]

X = df[["No_Urut_Asli"] + features]
y = df["Result"]

# Split data 80% training dan 20% testing
X_train, X_test, y_train, y_test = train_test_split(
    X,
    y,
    test_size=0.2,
    random_state=42,
    shuffle=True
)

# Gabungkan data training dan testing dengan label Result
data_training = X_train.copy()
data_training["Result"] = y_train

data_testing = X_test.copy()
data_testing["Result"] = y_test

# Hapus file Excel lama jika ada
for file in [TRAIN_OUTPUT, TEST_OUTPUT]:
    if os.path.exists(file):
        try:
            os.remove(file)
        except PermissionError:
            print(f"Tutup dulu file yang sedang terbuka: {file}")
            exit()

# Simpan data training dan testing ke Excel
data_training.to_excel(TRAIN_OUTPUT, index=False)
data_testing.to_excel(TEST_OUTPUT, index=False)

# Kolom untuk model, No_Urut_Asli tidak dipakai dalam training
X_train_model = X_train[features]
X_test_model = X_test[features]

# Standarisasi data
scaler = StandardScaler()
X_train_scaled = scaler.fit_transform(X_train_model)
X_test_scaled = scaler.transform(X_test_model)

# Menggunakan nilai K = 5
k_value = 5

# Training model KNN
knn = KNeighborsClassifier(n_neighbors=k_value)
knn.fit(X_train_scaled, y_train)

# Testing model
y_pred = knn.predict(X_test_scaled)

# Evaluasi model
accuracy = accuracy_score(y_test, y_pred)
precision = precision_score(y_test, y_pred, average="macro")
recall = recall_score(y_test, y_pred, average="macro")
f1 = f1_score(y_test, y_pred, average="macro")

accuracy_percent = round(accuracy * 100, 2)
precision_percent = round(precision * 100, 2)
recall_percent = round(recall * 100, 2)
f1_percent = round(f1 * 100, 2)

print("=" * 60)
print("HASIL EVALUASI MODEL KNN")
print("=" * 60)
print(f"Total Data      : {len(df)}")
print(f"Data Training   : {len(data_training)}")
print(f"Data Testing    : {len(data_testing)}")
print(f"K yang digunakan: {k_value}")
print(f"Accuracy        : {accuracy_percent:.2f}%")
print(f"Precision       : {precision_percent:.2f}%")
print(f"Recall          : {recall_percent:.2f}%")
print(f"F1-Score        : {f1_percent:.2f}%")
print("=" * 60)
print(classification_report(y_test, y_pred))

# Data info model agar output /model-info sesuai
model_info = {
    "accuracy": accuracy_percent,
    "algorithm": "K-Nearest Neighbors (KNN)",
    "classes": classes,
    "features": features,
    "k_value": k_value,
    "status": "ready",
    "total_data": len(df)
}

# Simpan model ke file .pkl
with open(MODEL_PATH, "wb") as f:
    pickle.dump({
        "model": knn,
        "scaler": scaler,

        # Data utama untuk Flask API
        "model_info": model_info,

        # Data tambahan
        "best_k": k_value,
        "accuracy": accuracy_percent,
        "precision": precision_percent,
        "recall": recall_percent,
        "f1_score": f1_percent,
        "total_data": len(df),
        "data_training": len(data_training),
        "data_testing": len(data_testing),
        "algorithm": "K-Nearest Neighbors (KNN)",
        "classes": classes,
        "features": features,
        "status": "ready"
    }, f)

# Diagram pembagian data
plt.figure(figsize=(7, 5))
plt.bar(
    ["Data Training", "Data Testing"],
    [len(data_training), len(data_testing)]
)
plt.title("Diagram Pembagian Data Training dan Testing")
plt.xlabel("Jenis Data")
plt.ylabel("Jumlah Data")

for i, value in enumerate([len(data_training), len(data_testing)]):
    plt.text(i, value + 10, str(value), ha="center")

plt.tight_layout()
plt.savefig(DIAGRAM_SPLIT, dpi=300)
plt.close()

# Diagram metrik evaluasi
metrics = ["Akurasi", "Precision", "Recall", "F1-Score"]
values = [
    accuracy_percent,
    precision_percent,
    recall_percent,
    f1_percent
]

plt.figure(figsize=(8, 5))
plt.bar(metrics, values)
plt.title("Diagram Metrik Evaluasi Model KNN")
plt.xlabel("Metrik Evaluasi")
plt.ylabel("Nilai (%)")
plt.ylim(0, 105)

for i, value in enumerate(values):
    plt.text(i, value + 1, f"{value:.2f}%", ha="center")

plt.tight_layout()
plt.savefig(DIAGRAM_METRIK, dpi=300)
plt.close()

# Confusion Matrix
cm = confusion_matrix(y_test, y_pred)

plt.figure(figsize=(6, 5))
plt.imshow(cm)
plt.title("Confusion Matrix Model KNN")
plt.xlabel("Prediksi")
plt.ylabel("Aktual")
plt.xticks([0, 1], ["Tidak Anemia", "Anemia"])
plt.yticks([0, 1], ["Tidak Anemia", "Anemia"])

for i in range(len(cm)):
    for j in range(len(cm[i])):
        plt.text(j, i, cm[i, j], ha="center", va="center")

plt.colorbar()
plt.tight_layout()
plt.savefig(DIAGRAM_CM, dpi=300)
plt.close()

print("File berhasil dibuat:")
print("- data_training.xlsx")
print("- data_testing.xlsx")
print("- diagram_pembagian_data.png")
print("- diagram_metrik_evaluasi.png")
print("- confusion_matrix.png")
print("- knn_model.pkl")

print("\nOutput model-info:")
print(model_info)