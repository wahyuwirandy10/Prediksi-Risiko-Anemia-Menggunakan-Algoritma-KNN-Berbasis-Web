#!/usr/bin/env python3
"""
Flask API for Anemia Prediction using KNN
Skripsi: Prediksi Risiko Penyakit Anemia Menggunakan Algoritma KNN Berbasis Web
"""

from flask import Flask, request, jsonify
from flask_cors import CORS
import pickle
import numpy as np
import os
import traceback

app = Flask(__name__)
CORS(app)

MODEL_PATH = os.path.join(os.path.dirname(__file__), 'knn_model.pkl')

def load_model():
    with open(MODEL_PATH, 'rb') as f:
        return pickle.load(f)

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()
        if not data:
            return jsonify({'error': 'No data provided'}), 400

        required = ['gender', 'hemoglobin', 'mch', 'mchc', 'mcv']
        for field in required:
            if field not in data:
                return jsonify({'error': f'Missing field: {field}'}), 400

        gender = int(data['gender'])
        hemoglobin = float(data['hemoglobin'])
        mch = float(data['mch'])
        mchc = float(data['mchc'])
        mcv = float(data['mcv'])

        # Validation ranges
        if hemoglobin < 1 or hemoglobin > 25:
            return jsonify({'error': 'Hemoglobin harus antara 1-25 g/dL'}), 400
        if mch < 10 or mch > 50:
            return jsonify({'error': 'MCH harus antara 10-50 pg'}), 400
        if mchc < 20 or mchc > 45:
            return jsonify({'error': 'MCHC harus antara 20-45 g/dL'}), 400
        if mcv < 50 or mcv > 130:
            return jsonify({'error': 'MCV harus antara 50-130 fL'}), 400

        model_data = load_model()
        model = model_data['model']
        scaler = model_data['scaler']

        features = np.array([[gender, hemoglobin, mch, mchc, mcv]])
        features_scaled = scaler.transform(features)

        prediction = model.predict(features_scaled)[0]
        probabilities = model.predict_proba(features_scaled)[0]

        # Risk level calculation
        prob_anemia = float(probabilities[1])
        if prob_anemia >= 0.8:
            risk_level = 'Sangat Tinggi'
            risk_color = '#ef4444'
        elif prob_anemia >= 0.6:
            risk_level = 'Tinggi'
            risk_color = '#f97316'
        elif prob_anemia >= 0.4:
            risk_level = 'Sedang'
            risk_color = '#eab308'
        elif prob_anemia >= 0.2:
            risk_level = 'Rendah'
            risk_color = '#22c55e'
        else:
            risk_level = 'Sangat Rendah'
            risk_color = '#16a34a'

        # Clinical interpretation
        interpretations = []
        if hemoglobin < 12:
            interpretations.append('Hemoglobin rendah (< 12 g/dL) - indikator kuat anemia')
        elif hemoglobin < 13.5:
            interpretations.append('Hemoglobin dalam batas rendah normal')
        
        if mch < 27:
            interpretations.append('MCH rendah (< 27 pg) - kemungkinan anemia mikrositik')
        elif mch > 33:
            interpretations.append('MCH tinggi (> 33 pg) - kemungkinan anemia makrositik')
        
        if mchc < 32:
            interpretations.append('MCHC rendah (< 32 g/dL) - anemia hipokromik')
        
        if mcv < 80:
            interpretations.append('MCV rendah (< 80 fL) - anemia mikrositik')
        elif mcv > 100:
            interpretations.append('MCV tinggi (> 100 fL) - anemia makrositik')

        result = {
            'prediction': int(prediction),
            'result_label': 'Anemia' if prediction == 1 else 'Tidak Anemia',
            'probability_normal': round(float(probabilities[0]) * 100, 2),
            'probability_anemia': round(float(probabilities[1]) * 100, 2),
            'risk_level': risk_level,
            'risk_color': risk_color,
            'interpretations': interpretations,
            'model_accuracy': model_data.get('accuracy', 96.14),
            'k_value': model_data.get('best_k', 5),
            'input_data': {
                'gender': 'Laki-laki' if gender == 1 else 'Perempuan',
                'hemoglobin': hemoglobin,
                'mch': mch,
                'mchc': mchc,
                'mcv': mcv
            }
        }

        return jsonify(result)

    except Exception as e:
        traceback.print_exc()
        return jsonify({'error': str(e)}), 500


@app.route('/model-info', methods=['GET'])
def model_info():
    try:
        model_data = load_model()
        return jsonify({
            'algorithm': 'K-Nearest Neighbors (KNN)',
            'k_value': model_data.get('best_k', 5),
            'accuracy': model_data.get('accuracy', 96.14),
            'total_data': model_data.get('total_data', 1421),
            'features': ['Gender', 'Hemoglobin', 'MCH', 'MCHC', 'MCV'],
            'classes': ['Tidak Anemia (0)', 'Anemia (1)'],
            'status': 'ready'
        })
    except Exception as e:
        return jsonify({'error': str(e), 'status': 'error'}), 500


@app.route('/health', methods=['GET'])
def health():
    return jsonify({'status': 'ok', 'message': 'Anemia Prediction API is running'})


if __name__ == '__main__':
    print("=" * 60)
    print("  Anemia Prediction API - KNN Model")
    print("  Running on http://localhost:5000")
    print("=" * 60)
    app.run(host='0.0.0.0', port=5000, debug=False)
