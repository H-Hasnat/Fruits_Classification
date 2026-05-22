## 🍎 Fruits Classification using PyTorch & VGG16 (Transfer Learning)

### 📌 Introduction

This repository contains an end-to-end Deep Learning pipeline for multi-class image classification, utilizing the massive **Fruits-360** dataset. The primary goal of this project is to accurately identify various classes of fruits and vegetables by leveraging the power of **Transfer Learning**.

Instead of training a model from scratch, this project utilizes the state-of-the-art pre-trained **VGG16** convolutional neural network. By freezing the early feature-extraction layers and engineering a custom, highly optimized fully connected classifier block, the model achieves excellent accuracy and smooth convergence without catastrophic overfitting.

### ✨ Key Features & Technical Highlights

* **Framework:** Built entirely using **PyTorch**.
* **Architecture:** Pre-trained **VGG16** backend with a customized deep classifier head.
* **Robust Regularization:** Integrated **Batch Normalization** and **Dropout (p=0.4)** layers within the custom fully connected block. This ensures stable gradients and actively prevents the model from memorizing the training data.
* **Advanced Data Pipeline:** Implemented dynamic data augmentation—including Random Horizontal Flips and Random Rotations—alongside standard ImageNet normalization to improve model generalization.
* **Optimization:** Trained using the Adam optimizer with a carefully tuned learning rate (1e-5) and weight decay, resulting in a perfectly smooth training and validation loss curve.

### 🚀 Resources

You can view the full code directly in your browser using Google Colab:

[![Open In Colab](https://colab.research.google.com/assets/colab-badge.svg)](https://colab.research.google.com/drive/1ZqUYrA5nsD0W__k3lD9QnILY37GOSXsM?usp=sharing)
