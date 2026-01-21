<!-- CSS SECTION -->
<style>
    .formal-table-container {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        overflow: hidden;

    }

    .table-formal {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Segoe UI', sans-serif;
    }

    .table-formal thead {
        background-color: #343a40;
        /* Header Gelap Elegan */
        color: #fff;
    }

    .table-formal thead th {
        padding: 15px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border-right: 1px solid #454d55;
    }

    .table-formal tbody tr:nth-child(even) {
        background-color: #f8f9fa;
        /* Zebra Striping Halus */
    }

    .table-formal td {
        padding: 15px;
        vertical-align: top;
        border-right: 1px solid #dee2e6;
        color: #333;
    }

    .table-formal td:last-child,
    .table-formal th:last-child {
        border-right: none;
    }

    .value-emphasis {
        font-family: 'Consolas', 'Monaco', monospace;
        /* Font angka tegas */
        font-weight: bold;
        font-size: 1.1rem;
    }

    .section-heading {
        border-left: 5px solid #dc3545;
        /* Aksen merah di kiri judul */
        padding-left: 15px;
        margin-top: 3rem;
        margin-bottom: 20px;
        font-weight: bold;
        color: #343a40;
    }
</style>

<!-- CONTENT -->
<div class="mb-5">
    <h5 class="section-heading">CAPAIAN HASIL BELAJAR</h5>

    <div class="formal-table-container">
        <table class="table-formal">
            <thead>
                <tr>
                    <th width="35%">Mata Pelajaran</th>
                    <th width="10%" class="text-center">Nilai</th>
                    <th width="10%" class="text-center">Predikat</th>
                    <th width="45%">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nilai as $row)
                <tr>
                    <td class="fw-bold">{{ $row['mata_pelajaran'] }}</td>

                    <td class="text-center">
                        <span class="value-emphasis text-dark">{{ $row['nilai_akhir'] }}</span>
                    </td>

                    <td class="text-center">
                        <span class="value-emphasis text-primary">{{ $row['predikat'] }}</span>
                    </td>

                    <td style="font-size: 0.95rem; text-align: justify; color: #555;">
                        {{ $row['deskripsi'] }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>