package layanan

import (
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"net/http"
	"service_cuti/internal/model"
)

type ApprovalChainLayanan struct {
	pegawaiServiceURL string
}

func NewApprovalChainLayanan(pegawaiServiceURL string) *ApprovalChainLayanan {
	return &ApprovalChainLayanan{pegawaiServiceURL: pegawaiServiceURL}
}

// Ambil semua user dengan level tertentu
func (s *ApprovalChainLayanan) GetUsersByLevel(level uint) ([]model.Pegawai, error) {
	url := fmt.Sprintf("%s/api/v1/admin/users?level=%d", s.pegawaiServiceURL, level)
	resp, err := http.Get(url)
	if err != nil {
		return nil, err
	}
	defer resp.Body.Close()
	body, _ := io.ReadAll(resp.Body)
	var users []model.Pegawai
	if err := json.Unmarshal(body, &users); err != nil {
		// Jika gagal, coba parse sebagai response object {data: [...]}
		var wrapper struct { Data []model.Pegawai `json:"data"` }
		if err2 := json.Unmarshal(body, &wrapper); err2 == nil {
			return wrapper.Data, nil
		}
		return nil, err
	}
	return users, nil
}

// GenerateApprovalChain: cari approver per unit, jika tidak ada ambil dari manapun
func (s *ApprovalChainLayanan) GenerateApprovalChain(levelPengaju uint, unitPengaju uint) ([]uint, error) {
	var approverIDs []uint
	targetLevels := []uint{3, 5, 8} // sesuaikan urutan approval

	for _, lvl := range targetLevels {
		users, err := s.GetUsersByLevel(lvl)
		if err != nil || len(users) == 0 {
			continue
		}
		var found *model.Pegawai
		for i := range users {
			if users[i].IDUnit == unitPengaju {
				found = &users[i]
				break
			}
		}
		if found == nil {
			found = &users[0] // ambil user pertama dari level itu
		}
		if !containsID(approverIDs, found.IDPegawai) {
			approverIDs = append(approverIDs, found.IDPegawai)
		}
	}

	// Jika masih kosong, cari user level 8 sebagai fallback terakhir
	if len(approverIDs) == 0 {
		users, err := s.GetUsersByLevel(8)
		if err == nil && len(users) > 0 {
			approverIDs = append(approverIDs, users[0].IDPegawai)
		} else {
			return nil, errors.New("tidak ada approver tersedia")
		}
	}
	return approverIDs, nil
}

func containsID(slice []uint, item uint) bool {
	for _, v := range slice {
		if v == item {
			return true
		}
	}
	return false
}