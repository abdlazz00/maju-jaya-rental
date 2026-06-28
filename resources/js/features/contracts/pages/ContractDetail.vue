<template>
  <AdminLayout :title="`Kontrak ${contract.contract_number}`" :subtitle="`Booking Ref: ${contract.booking?.booking_number}`" :breadcrumbs="breadcrumbs">
    <template #topbar-actions>
      <div style="display: flex; gap: 0.5rem">
        <!-- Share link button -->
        <button @click="copyShareLink" class="nb-btn nb-btn-sm" :class="linkCopied ? 'nb-btn-success' : 'nb-btn-outline'">
          <svg v-if="!linkCopied" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
          </svg>
          {{ linkCopied ? 'Link Disalin!' : 'Bagikan ke Customer' }}
        </button>
        <a :href="`/${$page.props.auth.role_prefix}/contracts/${contract.id}/pdf`" class="nb-btn nb-btn-primary nb-btn-sm" target="_blank">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          Unduh PDF
        </a>
        <Link :href="`/${$page.props.auth.role_prefix}/contracts`" class="nb-btn nb-btn-outline nb-btn-sm">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 15px; height: 15px">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali
        </Link>
      </div>
    </template>

    <div style="display: grid; grid-template-columns: 1fr 360px; gap: 1.5rem; align-items: start">
      <!-- Left Column: Details + Documents -->
      <div style="display: flex; flex-direction: column; gap: 1.5rem">
        
        <!-- Contract Meta and Status -->
        <div class="nb-card">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem">
            <div>
              <p style="font-family: var(--font-mono); font-size: 1.25rem; font-weight: 900">{{ contract.contract_number }}</p>
              <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.125rem">Dibuat otomatis pada {{ formatDate(contract.created_at) }}</p>
            </div>
            <span class="nb-badge" :class="statusBadge(contract.status)">{{ statusLabel(contract.status) }}</span>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.25rem">
            <div>
              <p class="nb-label">Customer / Penyewa</p>
              <p style="font-weight: 700; font-size: 0.95rem">{{ contract.booking?.customer_name }}</p>
              <p style="font-size: 0.8rem; color: #6b7280">{{ contract.booking?.customer_phone }}</p>
            </div>
            <div>
              <p class="nb-label">Kendaraan</p>
              <p style="font-weight: 700; font-size: 0.95rem">{{ contract.booking?.vehicle?.brand }} {{ contract.booking?.vehicle?.model }}</p>
              <p style="font-size: 0.8rem; color: #6b7280">{{ contract.booking?.vehicle?.license_plate }}</p>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.25rem; padding-top: 1rem; border-top: 2px solid var(--color-black)">
            <div>
              <p class="nb-label">Tanggal Mulai</p>
              <p style="font-weight: 600">{{ formatDate(contract.booking?.start_date) }}</p>
            </div>
            <div>
              <p class="nb-label">Rencana Kembali (Agreed)</p>
              <p style="font-weight: 600">{{ formatDate(contract.agreed_return_date) }}</p>
            </div>
            <div>
              <p class="nb-label">Tanggal Dikembalikan (Actual)</p>
              <p style="font-weight: 600">{{ contract.actual_return_date ? formatDate(contract.actual_return_date) : '-' }}</p>
            </div>
          </div>
        </div>

        <!-- Biaya & Denda Detail -->
        <div class="nb-card" style="background: var(--color-yellow-light)">
          <p class="nb-section-title" style="border-bottom-color: var(--color-black)">Rincian Biaya & Denda</p>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 0.75rem">
            <div>
              <p class="nb-label">Harga Sewa / Hari</p>
              <p style="font-weight: 700; font-family: var(--font-mono)">{{ formatRupiah(contract.booking?.price_per_day) }}</p>
            </div>
            <div>
              <p class="nb-label">Durasi Sewa</p>
              <p style="font-weight: 700; font-family: var(--font-mono)">{{ contract.booking?.total_days }} hari</p>
            </div>
            <div>
              <p class="nb-label">Total Sewa</p>
              <p style="font-weight: 700; font-family: var(--font-mono)">{{ formatRupiah(contract.booking?.total_price) }}</p>
            </div>
            <div>
              <p class="nb-label">Tarif Denda / Hari</p>
              <p style="font-weight: 700; font-family: var(--font-mono); color: var(--color-red-dark)">{{ formatRupiah(contract.late_fee_per_day) }}</p>
            </div>
            <div v-if="contract.late_days > 0" style="grid-column: 1 / -1; padding-top: 0.5rem; border-top: 1px dashed var(--color-black)">
              <div style="display: flex; justify-content: space-between">
                <div>
                  <p class="nb-label" style="color: var(--color-red-dark)">Keterlambatan</p>
                  <p style="font-weight: 700; color: var(--color-red-dark)">{{ contract.late_days }} hari</p>
                </div>
                <div style="text-align: right">
                  <p class="nb-label" style="color: var(--color-red-dark)">Total Denda</p>
                  <p style="font-weight: 900; font-family: var(--font-mono); color: var(--color-red-dark)">{{ formatRupiah(contract.total_late_fee) }}</p>
                </div>
              </div>
            </div>
          </div>

          <div style="margin-top: 1rem; padding-top: 1rem; border-top: 2px solid var(--color-black); display: flex; justify-content: space-between; align-items: center">
            <span style="font-weight: 900; text-transform: uppercase; font-size: 0.9rem">Total Tagihan</span>
            <span style="font-size: 1.35rem; font-weight: 900; font-family: var(--font-mono)">{{ formatRupiah(Number(contract.booking?.total_price) + Number(contract.total_late_fee)) }}</span>
          </div>
        </div>

        <!-- Panel Pembayaran -->
        <div v-if="['confirmed', 'returned', 'closed'].includes(contract.status)" class="nb-card">
          <p class="nb-section-title" style="margin-bottom: 1.25rem">Pembayaran</p>

          <!-- DP Section -->
          <div style="padding-bottom: 1.25rem; border-bottom: 2px dashed #e5e7eb">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem">
              <div>
                <p style="font-weight: 700; font-size: 0.9rem">Uang Muka (DP {{ contract.dp_percentage }}%)</p>
                <p style="font-family: var(--font-mono); font-size: 1.1rem; font-weight: 900; margin-top: 0.125rem">{{ formatRupiah(computedDpAmount) }}</p>
              </div>
              <span v-if="contract.dp_paid" class="nb-badge nb-badge-green">Lunas</span>
              <span v-else class="nb-badge nb-badge-yellow">Belum Bayar</span>
            </div>

            <div v-if="contract.dp_paid" style="background: #f9fafb; border: 1.5px solid #e5e7eb; padding: 0.6rem 0.75rem; font-size: 0.8rem; margin-bottom: 0.5rem">
              <p>Dibayar: <strong>{{ formatDate(contract.dp_paid_at) }}</strong></p>
              <p>Metode: <strong style="text-transform: uppercase">{{ contract.dp_payment_method }}</strong></p>
            </div>

            <div v-if="!contract.dp_paid" style="display: flex; gap: 0.5rem; margin-top: 0.5rem">
              <select v-model="dpMethod" class="nb-input" style="flex: 1; font-size: 0.85rem; padding: 0.35rem 0.5rem; height: auto">
                <option value="">Metode Bayar...</option>
                <option value="cash">Tunai (Cash)</option>
                <option value="transfer">Transfer Bank</option>
                <option value="qris">QRIS</option>
              </select>
              <button @click="recordDpPayment" :disabled="!dpMethod || submittingDp" class="nb-btn nb-btn-primary nb-btn-sm" style="white-space: nowrap">
                {{ submittingDp ? 'Menyimpan...' : 'Catat DP' }}
              </button>
            </div>
            <div v-else style="display: flex; gap: 0.5rem; margin-top: 0.5rem">
              <a :href="`/${prefix}/contracts/${contract.id}/receipt/dp`" target="_blank" class="nb-btn nb-btn-outline nb-btn-sm" style="flex: 1; justify-content: center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                Cetak Kwitansi DP
              </a>
            </div>
          </div>

          <!-- Final Payment Section -->
          <div v-if="['returned', 'closed'].includes(contract.status)" style="padding-top: 1.25rem">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem">
              <div>
                <p style="font-weight: 700; font-size: 0.9rem">Pelunasan</p>
                <p style="font-family: var(--font-mono); font-size: 1.1rem; font-weight: 900; margin-top: 0.125rem">{{ formatRupiah(computedFinalAmount) }}</p>
                <p v-if="contract.late_days > 0" style="font-size: 0.75rem; color: var(--color-red-dark); margin-top: 0.125rem">
                  Termasuk denda {{ contract.late_days }} hari
                </p>
              </div>
              <span v-if="contract.final_paid" class="nb-badge nb-badge-green">Lunas</span>
              <span v-else class="nb-badge nb-badge-red">Belum Lunas</span>
            </div>

            <div v-if="contract.final_paid" style="background: #f9fafb; border: 1.5px solid #e5e7eb; padding: 0.6rem 0.75rem; font-size: 0.8rem; margin-bottom: 0.5rem">
              <p>Dibayar: <strong>{{ formatDate(contract.final_paid_at) }}</strong></p>
              <p>Metode: <strong style="text-transform: uppercase">{{ contract.final_payment_method }}</strong></p>
            </div>

            <div v-if="!contract.final_paid" style="display: flex; gap: 0.5rem; margin-top: 0.5rem">
              <select v-model="finalMethod" class="nb-input" style="flex: 1; font-size: 0.85rem; padding: 0.35rem 0.5rem; height: auto">
                <option value="">Metode Bayar...</option>
                <option value="cash">Tunai (Cash)</option>
                <option value="transfer">Transfer Bank</option>
                <option value="qris">QRIS</option>
              </select>
              <button @click="recordFinalPayment" :disabled="!finalMethod || submittingFinal" class="nb-btn nb-btn-success nb-btn-sm" style="white-space: nowrap">
                {{ submittingFinal ? 'Menyimpan...' : 'Catat Pelunasan' }}
              </button>
            </div>
            <div v-else style="display: flex; gap: 0.5rem; margin-top: 0.5rem">
              <a :href="`/${prefix}/contracts/${contract.id}/receipt/final`" target="_blank" class="nb-btn nb-btn-outline nb-btn-sm" style="flex: 1; justify-content: center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                Cetak Kwitansi Pelunasan
              </a>
            </div>
          </div>
        </div>

        <!-- Dokumen Jaminan -->
        <div class="nb-card">
          <p class="nb-section-title">Dokumen Jaminan</p>
          
          <!-- Upload Form -->
          <div style="margin-bottom: 1.25rem; padding-bottom: 1.25rem; border-bottom: 2px dashed #ddd">
            <label class="nb-label">Unggah Dokumen Jaminan (PDF, JPG, PNG)</label>
            <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem">
              <input type="file" ref="guaranteeFileRef" @change="handleFileChange($event, 'guarantee_doc')" style="display: none" accept=".pdf,.jpg,.jpeg,.png" />
              <button type="button" @click="$refs.guaranteeFileRef.click()" class="nb-btn nb-btn-outline nb-btn-sm" style="flex: 1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Pilih File
              </button>
              <span v-if="filesToUpload.guarantee_doc" style="align-self: center; font-size: 0.8rem; font-weight: 600; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; max-width: 200px">
                {{ filesToUpload.guarantee_doc.name }}
              </span>
              <button v-if="filesToUpload.guarantee_doc" @click="uploadFile('guarantee_doc')" class="nb-btn nb-btn-primary nb-btn-sm" :disabled="uploading.guarantee_doc">
                {{ uploading.guarantee_doc ? 'Mengunggah...' : 'Unggah' }}
              </button>
            </div>
            <span v-if="uploadErrors.guarantee_doc" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ uploadErrors.guarantee_doc }}</span>
          </div>

          <!-- Document List -->
          <div v-if="documents.guarantee_docs?.length" style="display: flex; flex-direction: column; gap: 0.5rem">
            <div v-for="doc in documents.guarantee_docs" :key="doc.id" style="border: 2px solid black; padding: 0.75rem; display: flex; justify-content: space-between; align-items: center; background: #f9f9f9">
              <div style="display: flex; align-items: center; gap: 0.5rem; min-width: 0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px; color: #4b5563; flex-shrink: 0">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <div style="min-width: 0">
                  <a :href="`/storage/${doc.file_path}`" target="_blank" class="font-bold text-black" style="font-size: 0.85rem; text-decoration: underline; word-break: break-all">
                    {{ doc.file_name }}
                  </a>
                  <p style="font-size: 0.7rem; color: #6b7280">Diunggah oleh {{ doc.uploader?.name }} pada {{ formatDate(doc.created_at) }}</p>
                </div>
              </div>
              <button @click="deleteDoc(doc.id)" class="nb-btn nb-btn-danger nb-btn-sm" style="padding: 0.25rem 0.5rem">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 14px; height: 14px">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
              </button>
            </div>
          </div>
          <div v-else style="font-size: 0.85rem; color: #9ca3af; text-align: center; padding: 1.5rem">
            Belum ada dokumen jaminan diunggah.
          </div>
        </div>

      </div>

      <!-- Right Column: Status Panel + Handover/Return Photos -->
      <div style="display: flex; flex-direction: column; gap: 1.5rem">
        
        <!-- Status Control -->
        <div class="nb-card">
          <p class="nb-section-title" style="margin-bottom: 1rem">Alur & Aksi Kontrak</p>
          
          <!-- Flow Indicator -->
          <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.25rem">
            <div v-for="step in statusSteps" :key="step.value" style="display: flex; align-items: center; gap: 0.5rem">
              <div style="width: 8px; height: 8px; border-radius: 50%" :style="{ background: contract.status === step.value ? 'var(--color-yellow)' : '#d1d5db' }"></div>
              <span style="font-size: 0.8rem; font-weight: 600" :style="{ color: contract.status === step.value ? 'black' : '#9ca3af' }">{{ step.label }}</span>
            </div>
          </div>

          <!-- Actions -->
          <div v-if="contract.status === 'pending'">
            <button @click="updateStatus('confirmed')" class="nb-btn nb-btn-primary" style="width: 100%; justify-content: center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
              </svg>
              Tanda Tangani Kontrak
            </button>
          </div>

          <div v-else-if="contract.status === 'confirmed'">
            <label class="nb-label">Tanggal Dikembalikan *</label>
            <input type="date" v-model="actualReturnDate" class="nb-input" style="margin-bottom: 0.75rem" />
            <button @click="updateStatus('returned')" class="nb-btn nb-btn-primary" style="width: 100%; justify-content: center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Tandai Dikembalikan
            </button>
          </div>

          <div v-else-if="contract.status === 'returned'">
            <div class="nb-alert" style="font-size: 0.8rem; border-color: var(--color-yellow); background: #fefce8">
              Unit telah dikembalikan. Lakukan pencatatan pelunasan di panel <strong>Pembayaran</strong> untuk menutup kontrak ini.
            </div>
          </div>

          <div v-else class="nb-alert nb-alert-success" style="font-size: 0.85rem">
            Kontrak telah selesai ditutup dan diarsipkan secara digital.
          </div>
        </div>

        <!-- Pre-Handover Photos (Max 10) -->
        <div class="nb-card">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem">
            <p class="nb-section-title animate-fade-in" style="margin-bottom: 0">Foto Pre-Handover</p>
            <span style="font-family: var(--font-mono); font-size: 0.75rem; font-weight: 700">
              {{ documents.pre_handover_photos?.length ?? 0 }}/10
            </span>
          </div>

          <!-- Upload trigger -->
          <div v-if="(documents.pre_handover_photos?.length ?? 0) < 10" style="margin-bottom: 1rem">
            <input type="file" ref="preFileRef" @change="handleFileChange($event, 'pre_handover_photo')" style="display: none" accept="image/*" />
            <div style="display: flex; gap: 0.5rem">
              <button type="button" @click="$refs.preFileRef.click()" class="nb-btn nb-btn-outline nb-btn-sm" style="flex: 1">
                Pilih Foto
              </button>
              <button v-if="filesToUpload.pre_handover_photo" @click="uploadFile('pre_handover_photo')" class="nb-btn nb-btn-primary nb-btn-sm" :disabled="uploading.pre_handover_photo">
                Unggah
              </button>
            </div>
            <p v-if="filesToUpload.pre_handover_photo" style="font-size: 0.75rem; margin-top: 0.25rem; font-weight: 600">{{ filesToUpload.pre_handover_photo.name }}</p>
            <span v-if="uploadErrors.pre_handover_photo" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ uploadErrors.pre_handover_photo }}</span>
          </div>

          <!-- Photo Grid -->
          <div v-if="documents.pre_handover_photos?.length" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem">
            <div v-for="pic in documents.pre_handover_photos" :key="pic.id" style="position: relative; border: 2px solid black; height: 80px; overflow: hidden; background: #eee">
              <img :src="`/storage/${pic.file_path}`" style="width: 100%; height: 100%; object-fit: cover" />
              <button @click="deleteDoc(pic.id)" style="position: absolute; top: 2px; right: 2px; background: var(--color-red); color: white; border: 2px solid black; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; cursor: pointer">
                &times;
              </button>
            </div>
          </div>
          <div v-else style="font-size: 0.8rem; color: #9ca3af; text-align: center; padding: 1rem">
            Belum ada foto pre-handover.
          </div>
        </div>

        <!-- Post-Return Photos (Max 10) -->
        <div class="nb-card">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem">
            <p class="nb-section-title" style="margin-bottom: 0">Foto Post-Return</p>
            <span style="font-family: var(--font-mono); font-size: 0.75rem; font-weight: 700">
              {{ documents.post_return_photos?.length ?? 0 }}/10
            </span>
          </div>

          <!-- Upload trigger -->
          <div v-if="(documents.post_return_photos?.length ?? 0) < 10" style="margin-bottom: 1rem">
            <input type="file" ref="postFileRef" @change="handleFileChange($event, 'post_return_photo')" style="display: none" accept="image/*" />
            <div style="display: flex; gap: 0.5rem">
              <button type="button" @click="$refs.postFileRef.click()" class="nb-btn nb-btn-outline nb-btn-sm" style="flex: 1">
                Pilih Foto
              </button>
              <button v-if="filesToUpload.post_return_photo" @click="uploadFile('post_return_photo')" class="nb-btn nb-btn-primary nb-btn-sm" :disabled="uploading.post_return_photo">
                Unggah
              </button>
            </div>
            <p v-if="filesToUpload.post_return_photo" style="font-size: 0.75rem; margin-top: 0.25rem; font-weight: 600">{{ filesToUpload.post_return_photo.name }}</p>
            <span v-if="uploadErrors.post_return_photo" style="color: var(--color-red); font-size: 0.75rem; font-weight: 700; display: block; margin-top: 0.25rem">{{ uploadErrors.post_return_photo }}</span>
          </div>

          <!-- Photo Grid -->
          <div v-if="documents.post_return_photos?.length" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem">
            <div v-for="pic in documents.post_return_photos" :key="pic.id" style="position: relative; border: 2px solid black; height: 80px; overflow: hidden; background: #eee">
              <img :src="`/storage/${pic.file_path}`" style="width: 100%; height: 100%; object-fit: cover" />
              <button @click="deleteDoc(pic.id)" style="position: absolute; top: 2px; right: 2px; background: var(--color-red); color: white; border: 2px solid black; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; cursor: pointer">
                &times;
              </button>
            </div>
          </div>
          <div v-else style="font-size: 0.8rem; color: #9ca3af; text-align: center; padding: 1rem">
            Belum ada foto post-return.
          </div>
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/shared/layouts/AdminLayout.vue';

const page = usePage();
const prefix = page.props.auth.role_prefix || 'admin';

const props = defineProps({
  contract:  { type: Object, required: true },
  documents: { type: Object, default: () => ({}) },
});

const breadcrumbs = computed(() => [
  { label: 'Dashboard', href: `/${prefix}/dashboard` },
  { label: 'Kontrak', href: `/${prefix}/contracts` },
  { label: props.contract.contract_number },
]);

const actualReturnDate = ref(props.contract.actual_return_date || new Date().toISOString().split('T')[0]);

// Calculated values — fall back to on-the-fly calc for old contracts where dp_amount wasn't stored
const computedDpAmount = computed(() => {
  const stored = Number(props.contract.dp_amount ?? 0);
  if (stored > 0) return stored;
  const total = Number(props.contract.booking?.total_price ?? 0);
  const pct   = Number(props.contract.dp_percentage ?? 50);
  return Math.round(total * pct / 100);
});

// Always recalculate from components — don't trust stored final_amount which may have been
// computed when dp_amount was still 0 (contracts created before payment columns were added)
const computedFinalAmount = computed(() => {
  const total   = Number(props.contract.booking?.total_price ?? 0);
  const dp      = computedDpAmount.value;
  const lateFee = Number(props.contract.total_late_fee ?? 0);
  return Math.max(0, total - dp + lateFee);
});

const dpMethod      = ref('');
const finalMethod   = ref('');
const submittingDp    = ref(false);
const submittingFinal = ref(false);

function recordDpPayment() {
  if (!dpMethod.value) return;
  submittingDp.value = true;
  router.post(`/${prefix}/contracts/${props.contract.id}/payment/dp`, {
    payment_method: dpMethod.value,
  }, {
    preserveScroll: true,
    onFinish: () => { submittingDp.value = false; },
  });
}

function recordFinalPayment() {
  if (!finalMethod.value) return;
  submittingFinal.value = true;
  router.post(`/${prefix}/contracts/${props.contract.id}/payment/final`, {
    payment_method: finalMethod.value,
  }, {
    preserveScroll: true,
    onFinish: () => { submittingFinal.value = false; },
  });
}

const linkCopied = ref(false);
function copyShareLink() {
  const url = `${window.location.origin}/kontrak/${props.contract.share_token}`;
  navigator.clipboard.writeText(url).then(() => {
    linkCopied.value = true;
    setTimeout(() => { linkCopied.value = false; }, 2500);
  });
}

const filesToUpload = reactive({
  guarantee_doc:      null,
  pre_handover_photo: null,
  post_return_photo:  null,
});

const uploading = reactive({
  guarantee_doc:      false,
  pre_handover_photo: false,
  post_return_photo:  false,
});

const uploadErrors = reactive({
  guarantee_doc:      null,
  pre_handover_photo: null,
  post_return_photo:  null,
});

const statusSteps = [
  { value: 'pending',   label: '1. Pending Tanda Tangan' },
  { value: 'confirmed', label: '2. Kontrak Aktif / Berjalan' },
  { value: 'returned',  label: '3. Kendaraan Dikembalikan' },
  { value: 'closed',    label: '4. Kontrak Ditutup' },
];

function handleFileChange(event, type) {
  const file = event.target.files[0];
  if (file) {
    filesToUpload[type] = file;
    uploadErrors[type] = null;
  }
}

function uploadFile(type) {
  const file = filesToUpload[type];
  if (!file) return;

  uploading[type] = true;
  uploadErrors[type] = null;

  const formData = new FormData();
  formData.append('file', file);
  formData.append('document_type', type);

  router.post(`/${prefix}/contracts/${props.contract.id}/documents`, formData, {
    preserveScroll: true,
    forceFormData:  true,
    onSuccess: () => {
      filesToUpload[type] = null;
      uploading[type] = false;
    },
    onError: (errors) => {
      uploadErrors[type] = errors.file || errors.document_type || 'Gagal mengunggah berkas.';
      uploading[type] = false;
    }
  });
}

function deleteDoc(docId) {
  if (confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
    router.delete(`/${prefix}/contracts/documents/${docId}`, {
      preserveScroll: true,
    });
  }
}

function updateStatus(newStatus) {
  router.patch(`/${prefix}/contracts/${props.contract.id}/status`, {
    status:             newStatus,
    actual_return_date: newStatus === 'returned' ? actualReturnDate.value : undefined,
  }, {
    preserveScroll: true,
  });
}

const statusLabel = (s) => ({
  pending:   'Pending',
  confirmed: 'Aktif',
  returned:  'Returned',
  closed:    'Closed',
}[s] ?? s);

const statusBadge = (s) => ({
  pending:   'nb-badge-yellow',
  confirmed: 'nb-badge-blue',
  returned:  'nb-badge-orange',
  closed:    'nb-badge-green',
}[s] ?? 'nb-badge-gray');

function formatDate(d) {
  if (!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' });
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(value);
}
</script>
